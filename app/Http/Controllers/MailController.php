<?php

namespace App\Http\Controllers;

use App\Models\Student;

class MailController extends Controller
{
    public function index()
    {
        $lowMeritStudents = Student::where('merit_points', '<=', 20)
            ->orderBy('merit_points')
            ->orderBy('name')
            ->get();

        $count = $lowMeritStudents->count();

        return view('mail.index', compact('lowMeritStudents', 'count'));
    }
}

