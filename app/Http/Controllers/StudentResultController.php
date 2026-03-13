<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentResultController extends Controller
{
    public function mine(Request $request)
    {
        $uid = (int)$request->session()->get('savsoft_uid', 0);

        $results = DB::table('savsoft_result as r')
            ->leftJoin('savsoft_quiz as q', 'q.quid', '=', 'r.quid')
            ->where('r.uid', $uid)
            ->orderByDesc('r.rid')
            ->select([
                'r.rid','r.quid','r.result_status','r.start_time','r.end_time',
                'r.score_obtained','r.percentage_obtained','r.total_time',
                'q.quiz_name'
            ])
            ->paginate(20);

        return view('student.results', compact('results'));
    }

    public function admin(Request $request)
    {
        $su = (int)$request->session()->get('auth.su', 99);
if (!in_array($su, [0, 2])) abort(403);

        $q = trim((string)$request->query('q', ''));

        $results = DB::table('savsoft_result as r')
            ->leftJoin('savsoft_quiz as qz', 'qz.quid', '=', 'r.quid')
            ->leftJoin('savsoft_users as u', 'u.uid', '=', 'r.uid')
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where('qz.quiz_name', 'like', "%$q%")
                   ->orWhere('u.email', 'like', "%$q%")
                   ->orWhere('u.first_name', 'like', "%$q%")
                   ->orWhere('u.last_name', 'like', "%$q%");
            })
            ->orderByDesc('r.rid')
            ->select([
                'r.rid','r.quid','r.uid','r.result_status','r.start_time','r.end_time',
                'r.score_obtained','r.percentage_obtained','r.total_time',
                'qz.quiz_name',
                'u.email','u.first_name','u.last_name'
            ])
            ->paginate(30)
            ->withQueryString();

        return view('admin.results', compact('results','q'));
    }
}
