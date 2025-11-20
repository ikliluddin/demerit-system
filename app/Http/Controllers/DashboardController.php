<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\User;
use App\Models\ContributionRecord;
use App\Models\OffenseRecord;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Statistics
        $totalStudents = Student::count();
        $totalUsers = User::count();
        $totalMeritGiven = ContributionRecord::sum('merit');
        $totalDemeritGiven = OffenseRecord::sum('demerit');

        $topStudents = Student::orderBy('merit_points', 'desc')
            ->take(10)
            ->get();

        $bottomStudents = Student::orderBy('merit_points', 'asc')
            ->take(10)
            ->get();

        // Recent Contributions (Last 10)
        $recentContributions = DB::table('contribution_records')
            ->join('students', 'contribution_records.student_id', '=', 'students.id')
            ->join('contributions', 'contribution_records.contribution_id', '=', 'contributions.id')
            ->join('users', 'contribution_records.assigned_by', '=', 'users.id')
            ->select(
                'contribution_records.id',
                'students.id as student_id',
                'students.name as student_name',
                'contributions.contribute_type as contribution_name',
                'contribution_records.merit',
                'users.name as assigned_by',
                'contribution_records.created_at'
            )
            ->orderBy('contribution_records.created_at', 'desc')
            ->take(10)
            ->get();

        // Recent Offenses (Last 10)
        $recentOffenses = DB::table('offense_records')
            ->join('students', 'offense_records.student_id', '=', 'students.id')
            ->join('offenses', 'offense_records.offense_id', '=', 'offenses.id')
            ->join('users', 'offense_records.assigned_by', '=', 'users.id')
            ->select(
                'offense_records.id',
                'students.id as student_id',
                'students.name as student_name',
                'offenses.offense_type as offense_name',
                'offense_records.demerit',
                'users.name as assigned_by',
                'offense_records.created_at'
            )
            ->orderBy('offense_records.created_at', 'desc')
            ->take(10)
            ->get();

        // Monthly Statistics for Chart (Last 6 months)
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthName = $month->format('M Y');
            
            $meritCount = ContributionRecord::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('merit');
            
            $demeritCount = OffenseRecord::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('demerit');
            
            $monthlyData[] = [
                'month' => $monthName,
                'merit' => $meritCount,
                'demerit' => $demeritCount,
            ];
        }

        // Current User's Statistics
        $userMeritGiven = ContributionRecord::where('assigned_by', Auth::id())->sum('merit');
        $userDemeritGiven = OffenseRecord::where('assigned_by', Auth::id())->sum('demerit');
        $userTotalAssignments = ContributionRecord::where('assigned_by', Auth::id())->count() + 
                                OffenseRecord::where('assigned_by', Auth::id())->count();

        return view('dashboard', compact(
            'totalStudents',
            'totalUsers',
            'totalMeritGiven',
            'totalDemeritGiven',
            'topStudents',
            'bottomStudents',
            'recentContributions',
            'recentOffenses',
            'monthlyData',
            'userMeritGiven',
            'userDemeritGiven',
            'userTotalAssignments'
        ));
    }
}