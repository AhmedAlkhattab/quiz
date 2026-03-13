<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SavsoftQuiz;
use App\Models\SavsoftUser;
use App\Models\SavsoftQbank;
use Illuminate\Support\Facades\DB;
use App\Models\SavsoftQcl;
use App\Models\SavsoftCategory;
use App\Models\SavsoftGroup;
use App\Models\SavsoftLevel;


class QuizController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string)$request->query('q', ''));

        $quiz = SavsoftQuiz::with('subject')
            ->when($q !== '', fn($qq) => $qq->where('quiz_name', 'like', "%$q%"))
            ->orderByDesc('quid')
            ->paginate(20)
            ->withQueryString();

        return view('quiz.index', compact('quiz', 'q'));
    }

    public function create()
    {
        $subjects = SavsoftCategory::with('groups')->orderBy('cid')->get();
        $groups   = SavsoftGroup::orderBy('gid')->get();
        return view('quiz.create', compact('subjects', 'groups'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'quiz_name'        => 'required|string|max:1000',
            'description'      => 'nullable|string',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after_or_equal:start_date',
            'duration'         => 'required|integer|min:1',
            'noq'              => 'required|integer|min:1',
            'pass_percentage'  => 'required|numeric|min:0|max:100',
            'maximum_attempts' => 'required|integer|min:1',
            'with_login'       => 'required|in:0,1',
            'view_answer'      => 'required|in:0,1',
            'quiz_price'       => 'nullable|numeric|min:0',
            'cid'              => 'required|integer|exists:savsoft_category,cid',
            'gids'             => 'nullable|array',
            'gids.*'           => 'integer|exists:savsoft_group,gid',
        ]);

        $uid  = (int) $request->session()->get('auth.id', 0);
        $user = SavsoftUser::find($uid);

        // gids: من الفورم أو تلقائياً من شعب المادة
        if (!empty($data['gids'])) {
            $gidsCsv = implode(',', array_map('intval', $data['gids']));
        } else {
            $subject = SavsoftCategory::with('groups')->find((int) $data['cid']);
            $gidsCsv = $subject ? $subject->getGidsCsv() : '0';
        }

        $quiz = SavsoftQuiz::create([
            'quiz_name'          => $data['quiz_name'],
            'description'        => $data['description'] ?? '',
            'start_date'         => strtotime($data['start_date']) ?: time(),
            'end_date'           => strtotime($data['end_date'])   ?: time(),
            'cid'                => (int) $data['cid'],
            'gids'               => $gidsCsv,
            'qids'               => '',
            'noq'                => (int) $data['noq'],
            'correct_score'      => '1',
            'incorrect_score'    => '0',
            'ip_address'         => (string) $request->ip(),
            'duration'           => (int) $data['duration'],
            'maximum_attempts'   => (int) $data['maximum_attempts'],
            'pass_percentage'    => (float) $data['pass_percentage'],
            'view_answer'        => (int) $data['view_answer'],
            'camera_req'         => 0,
            'question_selection' => 1,
            'gen_certificate'    => 0,
            'certificate_text'   => null,
            'with_login'         => (int) $data['with_login'],
            'quiz_template'      => 'Default',
            'uids'               => null,
            'inserted_by'        => $uid ?: 1,
            'inserted_by_name'   => $user ? trim(($user->first_name ?? '').' '.($user->last_name ?? '')) : 'Admin',
            'show_chart_rank'    => 1,
            'quiz_price'         => (float) ($data['quiz_price'] ?? 0),
        ]);

        return redirect()->route('quiz.edit', $quiz->quid)->with('success', 'تم إنشاء الاختبار');
    }

    public function edit($quid)
    {
        $quiz     = SavsoftQuiz::with('subject.groups')->findOrFail($quid);
        $subjects = SavsoftCategory::with('groups')->orderBy('cid')->get();
        $groups   = SavsoftGroup::orderBy('gid')->get();
        $start    = $quiz->start_date ? date('Y-m-d', (int)$quiz->start_date) : date('Y-m-d');
        $end      = $quiz->end_date   ? date('Y-m-d', (int)$quiz->end_date)   : date('Y-m-d');
        $selectedGids = SavsoftGroup::parseGids($quiz->gids);

        return view('quiz.edit', compact('quiz', 'start', 'end', 'subjects', 'groups', 'selectedGids'));
    }

    public function update(Request $request, $quid)
    {
        $quiz = SavsoftQuiz::findOrFail($quid);

        $data = $request->validate([
            'quiz_name'        => 'required|string|max:1000',
            'description'      => 'nullable|string',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after_or_equal:start_date',
            'duration'         => 'required|integer|min:1',
            'noq'              => 'required|integer|min:1',
            'pass_percentage'  => 'required|numeric|min:0|max:100',
            'maximum_attempts' => 'required|integer|min:1',
            'with_login'       => 'required|in:0,1',
            'view_answer'      => 'required|in:0,1',
            'quiz_price'       => 'nullable|numeric|min:0',
            'cid'              => 'required|integer|exists:savsoft_category,cid',
            'gids'             => 'nullable|array',
            'gids.*'           => 'integer|exists:savsoft_group,gid',
        ]);

        if (!empty($data['gids'])) {
            $gidsCsv = implode(',', array_map('intval', $data['gids']));
        } else {
            $subject = SavsoftCategory::with('groups')->find((int) $data['cid']);
            $gidsCsv = $subject ? $subject->getGidsCsv() : '0';
        }

        $quiz->update([
            'quiz_name'        => $data['quiz_name'],
            'description'      => $data['description'] ?? '',
            'start_date'       => strtotime($data['start_date']) ?: (int)$quiz->start_date,
            'end_date'         => strtotime($data['end_date'])   ?: (int)$quiz->end_date,
            'duration'         => (int) $data['duration'],
            'noq'              => (int) $data['noq'],
            'pass_percentage'  => (float) $data['pass_percentage'],
            'maximum_attempts' => (int) $data['maximum_attempts'],
            'with_login'       => (int) $data['with_login'],
            'view_answer'      => (int) $data['view_answer'],
            'quiz_price'       => (float) ($data['quiz_price'] ?? 0),
            'cid'              => (int) $data['cid'],
            'gids'             => $gidsCsv,
        ]);

        return redirect()->route('quiz.edit', $quid)->with('success', 'تم تحديث الاختبار');
    }

    public function destroy($quid)
    {
        SavsoftQuiz::where('quid', $quid)->delete();
        return redirect()->route('quiz.index')->with('success', 'تم حذف الاختبار');
    }

    public function questions(Request $request, $quid)
    {
        $quiz = SavsoftQuiz::findOrFail($quid);

        $selected    = array_filter(array_map('intval', explode(',', (string)$quiz->qids)));
        $selectedMap = array_flip($selected);

        $q   = trim((string)$request->query('q', ''));
        $cid = (int)$request->query('cid', 0);
        $lid = (int)$request->query('lid', 0);

        $questions = SavsoftQbank::query()
            ->when($cid > 0, fn($qq) => $qq->where('cid', $cid))
            ->when($lid > 0, fn($qq) => $qq->where('lid', $lid))
            ->when($q !== '', fn($qq) => $qq->where('question', 'like', "%$q%"))
            ->orderByDesc('qid')
            ->paginate(20)
            ->withQueryString();

        return view('quiz.questions', compact('quiz', 'questions', 'selectedMap', 'q', 'cid', 'lid'));
    }

    public function saveQuestions(Request $request, $quid)
    {
        $quiz = SavsoftQuiz::findOrFail($quid);

        $data = $request->validate([
            'qids'   => 'array',
            'qids.*' => 'integer',
        ]);

        $qids = array_values(array_unique(array_map('intval', $data['qids'] ?? [])));
        $noq  = (int)($quiz->noq ?? 0);
        if ($noq > 0 && count($qids) > $noq) {
            $qids = array_slice($qids, 0, $noq);
        }

        DB::transaction(function () use ($quiz, $quid, $qids) {
            $quiz->qids = implode(',', $qids);
            $quiz->save();

            DB::table('savsoft_qcl')->where('quid', $quid)->delete();
            if (!count($qids)) return;

            $rows  = [];
            $order = 1;
            foreach ($qids as $qid) {
                $rows[] = ['quid' => (int)$quid, 'qid' => (int)$qid, 'qno' => $order++];
            }
            DB::table('savsoft_qcl')->insert($rows);
        });

        return redirect()->route('quiz.questions', $quid)->with('success', 'تم حفظ الأسئلة');
    }

    public function qcl($quid)
    {
        $quiz       = SavsoftQuiz::findOrFail($quid);
        $rows       = SavsoftQcl::where('quid', $quid)->orderBy('qcl_id')->get();
        $categories = SavsoftCategory::orderBy('cid')->get();
        $levels     = SavsoftLevel::orderBy('lid')->get();

        return view('quiz.qcl', compact('quiz', 'rows', 'categories', 'levels'));
    }

    public function saveQcl(Request $request, $quid)
    {
        SavsoftQuiz::findOrFail($quid);

        $data = $request->validate([
            'cid'         => 'required|integer',
            'lid'         => 'required|integer',
            'noq'         => 'required|integer|min:1',
            'i_correct'   => 'required|numeric',
            'i_incorrect' => 'required|numeric',
        ]);

        SavsoftQcl::create([
            'quid'        => (int)$quid,
            'cid'         => (int)$data['cid'],
            'lid'         => (int)$data['lid'],
            'noq'         => (int)$data['noq'],
            'i_correct'   => (float)$data['i_correct'],
            'i_incorrect' => (float)$data['i_incorrect'],
        ]);

        return redirect()->route('quiz.qcl', $quid)->with('success', 'تم حفظ QCL');
    }

    public function deleteQcl($quid, $qcl_id)
    {
        SavsoftQcl::where('quid', $quid)->where('qcl_id', $qcl_id)->delete();
        return redirect()->route('quiz.qcl', $quid)->with('success', 'تم حذف السطر');
    }
}
