<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Loan;

class DashboardUser extends Controller
{
    public function index()
    {
        $dataBook=Book::all();

        return view('dashboardUser',compact('dataBook'));
    }

    public function history(Request $request)
    {
        $user=$request->user();

        $loanUser=$user->loanUsers;

        return view('historyUser',compact('loanUser'));
    }
}
