<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SavsoftUser;
use App\Models\SavsoftQuiz;
use App\Models\SavsoftResult;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $uid = $request->session()->get('savsoft_uid');
        $user = SavsoftUser::find($uid);

        $totalUsers  = SavsoftUser::count();
        $totalQuiz   = SavsoftQuiz::count();
        $totalResult = SavsoftResult::count();

        return view('dashboard', compact('user','totalUsers','totalQuiz','totalResult'));
    }
}
