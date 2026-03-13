<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\SavsoftQuiz;
use App\Models\SavsoftQcl;
use App\Models\SavsoftQbank;
use App\Models\SavsoftOption;

class StudentQuizController extends Controller
{
    private function attemptKey(int $quid): string
    {
        return "attempt_$quid";
    }

    public function start(Request $request, $quid)
    {
        
        $quiz = SavsoftQuiz::findOrFail($quid);

        $uid = (int)$request->session()->get('savsoft_uid', 0);
         // عدد المحاولات المسموحة
    $maxAttempts = (int)($quiz->maximum_attempts ?? 0);

    // لو 0 = منتهي / مقفول
    if ($maxAttempts === 0) {
        return redirect()->route('student.home')
            ->withErrors(['attempts' => 'هذا الاختبار منتهي أو غير متاح حالياً.']);
    }

    // نحسب عدد المحاولات السابقة
    $attemptsCount = DB::table('savsoft_result')
        ->where('quid', (int)$quid)
        ->where('uid', (int)$uid)
        ->count();

    if ($attemptsCount >= $maxAttempts) {
        return redirect()->route('student.home')
            ->withErrors(['attempts' => 'انتهت جميع محاولاتك لهذا الاختبار.']);
    }

        // قواعد QCL
        $rules = SavsoftQcl::where('quid', $quid)->get();
        if ($rules->isEmpty()) {
            return redirect()->route('student.home')
                ->withErrors(['qcl' => 'هذا الاختبار ما له قواعد أسئلة (QCL)']);
        }

        // اسحب أسئلة حسب cid/lid/noq
        $picked = [];
        foreach ($rules as $r) {
            $qs = SavsoftQbank::query()
                ->where('cid', (int)$r->cid)
                ->where('lid', (int)$r->lid)
                ->inRandomOrder()
                ->limit((int)$r->noq)
                ->pluck('qid')
                ->all();

            $picked = array_merge($picked, $qs);
        }

        $picked = array_values(array_unique(array_map('intval', $picked)));
        if (!count($picked)) {
            return redirect()->route('student.home')
                ->withErrors(['qbank' => 'لا توجد أسئلة مطابقة لقواعد الاختبار']);
        }

        $uid = (int)$request->session()->get('savsoft_uid', 0);
        $now = time();

        // categories من QCL (cids)
        $catIds = $rules->pluck('cid')->map(fn($v) => (int)$v)->unique()->values()->all();
        $categoriesCsv = implode(',', $catIds);

        // category_range: cid-lid-noq
        $categoryRange = $rules->map(function ($r) {
            return ((int)$r->cid) . '-' . ((int)$r->lid) . '-' . ((int)$r->noq);
        })->implode(',');

        // r_qids: قائمة الأسئلة المختارة
        $rQids = implode(',', $picked);

        // individual_time: صفر لكل سؤال
        $individualTime = implode(',', array_fill(0, count($picked), 0));

        // score_individual: صفر لكل سؤال بالبداية
        $scoreIndividual = implode(',', array_fill(0, count($picked), 0));

        // ✅ إدخال مطابق 100% لجدول savsoft_result عندك
        $resultData = [
            'quid' => (int)$quid,
            'uid' => $uid,
            'result_status' => 'Open',
            'start_time' => $now,
            'end_time' => 0,
            'categories' => $categoriesCsv,
            'category_range' => $categoryRange,
            'r_qids' => $rQids,
            'individual_time' => $individualTime,
            'total_time' => 0,
            'score_obtained' => 0,
            'percentage_obtained' => 0,
            'attempted_ip' => (string)$request->ip(),
            'score_individual' => $scoreIndividual,
            'photo' => '',
            'manual_valuation' => 0,
        ];

        $rid = DB::table('savsoft_result')->insertGetId($resultData, 'rid');

        // خزّن محاولة الاختبار في السيشن
        $request->session()->put($this->attemptKey((int)$quid), [
            'rid' => $rid,
            'qids' => $picked,
            'answers' => [], // qid => oid
            'started_at' => $now,
        ]);

        return redirect()->route('take.show', ['quid' => $quid, 'n' => 1]);
    }

    public function show(Request $request, $quid, $n)
    {
        $attempt = $request->session()->get($this->attemptKey((int)$quid));
        $quiz = SavsoftQuiz::findOrFail($quid);

$startedAt = (int)($attempt['started_at'] ?? time());
$durationSeconds = (int)($quiz->duration ?? 0) * 60;
$endAt = $startedAt + $durationSeconds;

$remaining = $endAt - time();
if ($durationSeconds > 0 && $remaining <= 0) {
    return redirect()->route('take.finish', $quid);
}

        if (!$attempt) return redirect()->route('take.start', $quid);

        $qids = $attempt['qids'];
        $idx = (int)$n - 1;
        if (!isset($qids[$idx])) return redirect()->route('take.finish', $quid);

        $qid = (int)$qids[$idx];

        $question = SavsoftQbank::where('qid', $qid)->firstOrFail();
        $options = SavsoftOption::where('qid', $qid)->get();

        $selectedOid = $attempt['answers'][$qid] ?? null;

        return view('take.question', compact('quid','n','question','options','selectedOid','remaining'));

    }

    public function submit(Request $request, $quid, $n)
    {
        $attempt = $request->session()->get($this->attemptKey((int)$quid));
        if (!$attempt) return redirect()->route('take.start', $quid);

        $qids = $attempt['qids'];
        $idx = (int)$n - 1;
        if (!isset($qids[$idx])) return redirect()->route('take.finish', $quid);

        $qid = (int)$qids[$idx];

        $data = $request->validate([
            'oid' => 'required|integer',
        ]);

        $oid = (int)$data['oid'];

        // خزّن بالسيشن
        $attempt['answers'][$qid] = $oid;
        $request->session()->put($this->attemptKey((int)$quid), $attempt);

        // ✅ مطابق 100% لجدول savsoft_answers عندك
        $uid = (int)$request->session()->get('savsoft_uid', 0);
        $rid = (int)$attempt['rid'];
        $qn  = (int)$n; // رقم السؤال داخل الاختبار

        // نص الخيار
        $qOptionText = DB::table('savsoft_options')->where('oid', $oid)->value('q_option');
        if ($qOptionText === null) {
            $qOptionText = DB::table('savsoft_options')->where('oid', $oid)->value('q_option1');
        }
        $qOptionText = (string)($qOptionText ?? '');

        // score_u = 1 إذا صحيح وإلا 0
        $scoreU = (double)(DB::table('savsoft_options')->where('oid', $oid)->value('score') ?? 0);

        // امسح القديم لنفس السؤال في نفس المحاولة
        DB::table('savsoft_answers')
            ->where('rid', $rid)
            ->where('qid', $qid)
            ->delete();

        DB::table('savsoft_answers')->insert([
            'qid' => (int)$qid,
            'q_option' => $qOptionText,
            'uid' => $uid,
            'score_u' => $scoreU,
            'rid' => $rid,
            'qn' => $qn,
        ]);

        return redirect()->route('take.show', ['quid' => $quid, 'n' => ((int)$n + 1)]);
    }

    public function finish(Request $request, $quid)
    {
        $attempt = $request->session()->get($this->attemptKey((int)$quid));
        if (!$attempt) return redirect()->route('take.start', $quid);

        $rid = (int)$attempt['rid'];
        $qids = $attempt['qids'];
        $answers = $attempt['answers'];

        // احسب الدرجة من جدول options (أو من answers.score_u)
        $correct = 0;
        $total = count($qids);

        if ($total > 0) {
            $oids = array_values(array_map('intval', $answers));
            $scores = DB::table('savsoft_options')
                ->whereIn('oid', $oids)
                ->pluck('score', 'oid')
                ->all();

            foreach ($qids as $qid) {
                $qid = (int)$qid;
                $oid = $answers[$qid] ?? null;
                if ($oid && ((int)($scores[$oid] ?? 0) === 1)) $correct++;
            }
        }

        $percent = $total ? round(($correct / $total) * 100, 2) : 0;

        // حدّث savsoft_result
        $end = time();
        $totalTime = max(0, $end - (int)($attempt['started_at'] ?? $end));

        DB::table('savsoft_result')->where('rid', $rid)->update([
            'end_time' => $end,
            'result_status' => 'Completed',
            'score_obtained' => (double)$correct,
            'percentage_obtained' => (double)$percent,
            'total_time' => (int)$totalTime,
        ]);

        $request->session()->forget($this->attemptKey((int)$quid));

        return view('take.finish', compact('rid','correct','total','percent'));
    }

    public function review(Request $request, $rid)
{
    $rid = (int)$rid;

    $uid = (int)$request->session()->get('savsoft_uid', 0);
    $user = $request->session()->get('savsoft_user');

    $result = DB::table('savsoft_result')->where('rid', $rid)->first();
    if (!$result) {
        abort(404, 'Result not found');
    }

    // حماية: الطالب يشوف نتيجته فقط - الأدمن يشوف الكل
    $isAdmin = (int)($user->su ?? 0) === 1;
    if (!$isAdmin && (int)$result->uid !== $uid) {
        abort(403, 'Not allowed');
    }

    // نجيب الإجابات + السؤال + الإجابة الصحيحة
    $rows = DB::table('savsoft_answers as a')
        ->join('savsoft_qbank as q', 'q.qid', '=', 'a.qid')
        ->where('a.rid', $rid)
        ->orderBy('a.qn')
        ->select([
            'a.qn',
            'a.qid',
            'a.q_option as user_answer',
            'a.score_u',
            'q.question',
            DB::raw("
                COALESCE(
                    (SELECT o.q_option FROM savsoft_options o 
                     WHERE o.qid = a.qid AND o.score = 1 AND o.q_option IS NOT NULL AND o.q_option <> '' 
                     LIMIT 1),
                    (SELECT o.q_option1 FROM savsoft_options o 
                     WHERE o.qid = a.qid AND o.score = 1 AND o.q_option1 IS NOT NULL AND o.q_option1 <> '' 
                     LIMIT 1),
                    ''
                ) as correct_answer
            "),
        ])
        ->get();

    return view('take.review', compact('result', 'rows'));
}

}
