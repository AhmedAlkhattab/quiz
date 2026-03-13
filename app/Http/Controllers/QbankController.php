<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SavsoftQbank;
use App\Models\SavsoftOption;
use App\Models\SavsoftCategory;
use App\Models\SavsoftLevel;
use App\Models\SavsoftUser;

class QbankController extends Controller
{
    public function index(Request $request)
    {
        $cid = (int) $request->query('cid', 0);
        $lid = (int) $request->query('lid', 0);
        $q   = trim((string) $request->query('q', ''));

        $questions = SavsoftQbank::query()
            ->when($cid > 0, fn($qq) => $qq->where('cid', $cid))
            ->when($lid > 0, fn($qq) => $qq->where('lid', $lid))
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where('question', 'like', "%$q%");
            })
            ->orderByDesc('qid')
            ->paginate(20)
            ->withQueryString();

        $categories = SavsoftCategory::orderBy('cid')->get();
        $levels     = SavsoftLevel::orderBy('lid')->get();

        return view('qbank.index', compact('questions','categories','levels','cid','lid','q'));
    }

    public function create()
    {
        $categories = SavsoftCategory::orderBy('cid')->get();
        $levels     = SavsoftLevel::orderBy('lid')->get();

        return view('qbank.create', compact('categories','levels'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cid' => 'required|integer',
            'lid' => 'required|integer',
            'question' => 'required|string',
            'description' => 'nullable|string',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string',
            'correct' => 'required|integer', // index of correct option
        ]);

        $uid = (int) $request->session()->get('savsoft_uid');
        $user = SavsoftUser::find($uid);

        // حفظ السؤال
        $q = SavsoftQbank::create([
            'question_type' => 'Multiple Choice Single Answer',
            'question' => $data['question'],
            'description' => $data['description'] ?? '',
            'question1' => null,
            'description1' => null,
            'cid' => (int)$data['cid'],
            'lid' => (int)$data['lid'],
            'no_time_served' => 0,
            'no_time_corrected' => 0,
            'no_time_incorrected' => 0,
            'no_time_unattempted' => 0,
            'inserted_by' => $uid,
            'inserted_by_name' => $user ? trim(($user->first_name ?? '').' '.($user->last_name ?? '')) : null,
            'paragraph' => null,
            'paragraph1' => null,
            'parent_id' => 0,
        ]);

        // حفظ الخيارات
        foreach ($data['options'] as $i => $opt) {
            $score = ((int)$data['correct'] === (int)$i) ? 1 : 0;

            SavsoftOption::create([
                'qid' => $q->qid,
                'q_option' => $opt,
                'q_option_match' => null,
                'q_option1' => $opt,          // NOT NULL في الجدول
                'score' => $score,
                'q_option_match1' => '',      // NOT NULL في الجدول
            ]);
        }

        return redirect()->route('qbank.index')->with('ok', 'تم إضافة السؤال');
    }

    public function destroy($qid)
    {
        SavsoftOption::where('qid', $qid)->delete();
        SavsoftQbank::where('qid', $qid)->delete();

        return redirect()->route('qbank.index')->with('ok', 'تم حذف السؤال');
    }
}
