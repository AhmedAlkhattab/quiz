<?php

namespace App\Http\Controllers;

use App\Models\SavsoftQuiz;
use App\Models\SavsoftGroup;
use App\Models\Trainee;
use Illuminate\Http\Request;

class StudentHomeController extends Controller
{
    public function index(Request $request)
    {
        $now       = time();
        $auth      = $request->session()->get('auth');
        $traineeId = (int) ($auth['id'] ?? 0);

        // شعب الطالب
        $traineeGids = [];
        $myGroups    = collect();
        if ($traineeId > 0) {
            $trainee = Trainee::find($traineeId);
            if ($trainee) {
                $traineeGids = SavsoftGroup::parseGids($trainee->gid);
                if (!empty($traineeGids)) {
                    $myGroups = SavsoftGroup::whereIn('gid', $traineeGids)->get();
                }
            }
        }

        // جلب الاختبارات مع أسماء المواد
        $allActive = SavsoftQuiz::with('subject')
            ->where('start_date', '<=', $now)
            ->where('end_date',   '>=', $now)
            ->orderByDesc('quid')
            ->get();

        // فلترة بالشعب
        $quiz = $allActive->filter(function ($q) use ($traineeGids) {
            $quizGids = SavsoftGroup::parseGids($q->gids);
            if (empty($quizGids) || $quizGids === [0]) return true;
            return !empty(array_intersect($quizGids, $traineeGids));
        })->values();

        return view('student.home', compact('quiz', 'myGroups'));
    }
}
