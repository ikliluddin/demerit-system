<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;

            $query->where(function ($subQuery) use ($searchTerm) {
                $subQuery->where('ic', 'like', '%' . $searchTerm . '%')
                         ->orWhere('name', 'like', '%' . $searchTerm . '%');
            });
        }

        $users = $query->get();
        $count = $users->count();

        return view('user.index', compact('users', 'count'));
    }
    
    public function show($id, $name)
    {
        $user = User::where('id', $id)->where('name', urldecode($name))->firstOrFail();

        // Contribution Records (Merit yang diberikan)
        $contributions = DB::table('contribution_records')
            ->join('students', 'contribution_records.student_id', '=', 'students.id')
            ->join('contributions', 'contribution_records.contribution_id', '=', 'contributions.id')
            ->where('contribution_records.assigned_by', $user->id)
            ->select(
                'contribution_records.id as record_id', // Added this
                'students.id as student_id', // Added this
                'students.name as student_name',
                'contributions.contribute_type as contribution_name',
                'contribution_records.merit',
                'contribution_records.description',
                'contribution_records.created_at'
            )
            ->orderBy('contribution_records.created_at', 'desc')
            ->get();

        // Offense Records (Demerit yang diberikan)
        $offenses = DB::table('offense_records')
            ->join('students', 'offense_records.student_id', '=', 'students.id')
            ->join('offenses', 'offense_records.offense_id', '=', 'offenses.id')
            ->where('offense_records.assigned_by', $user->id)
            ->select(
                'offense_records.id as record_id', // Added this
                'students.id as student_id', // Added this
                'students.name as student_name',
                'offenses.offense_type as offense_name',
                'offense_records.demerit',
                'offense_records.description',
                'offense_records.created_at'
            )
            ->orderBy('offense_records.created_at', 'desc')
            ->get();

        // Jumlah Merit & Demerit
        $totalMeritGiven = $contributions->sum('merit');
        $totalMeritDeducted = $offenses->sum('demerit');

        return view(
            'user.personal',
            compact('user', 'contributions', 'offenses', 'totalMeritGiven', 'totalMeritDeducted')
        );
    }

    public function remove($id)
    {
        $user = User::findOrFail($id);
        
        DB::table('removed_users')->insert([
            'name' => $user->name,
            'email' => $user->email,
            'ic' => $user->ic,
            'role' => $user->role,
            'email_verified_at' => $user->email_verified_at,
            'password' => $user->password,
            'removed_by' => auth()->id(), // Assuming you have a user authentication system
            'remember_token' => $user->remember_token,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        $user->delete();
        
        return redirect()->route('users')->with('success', 'User removed successfully.');
    }

    // public function destroy(User $user)
    // {
    //     if ($user->id == Auth::id() || Auth::user()->role === 'admin') {
    //         $user->delete();
    //         return redirect()->route('users')->with('success', 'User deleted successfully.');
    //     }
        
    //     return redirect()->route('users')->with('error', 'You are not authorized to delete this user.');
    // }

    public function deleteContribution($id)
    {
        $record = DB::table('contribution_records')->where('id', $id)->first();
        
        if ($record) {
            // Deduct merit from student
            DB::table('students')
                ->where('id', $record->student_id)
                ->decrement('merit_points', $record->merit);
            
            // Delete the record
            DB::table('contribution_records')->where('id', $id)->delete();
            
            return redirect()->back()->with('success', 'Contribution record deleted successfully.');
        }
        
        return redirect()->back()->with('error', 'Record not found.');
    }

    public function deleteOffense($id)
    {
        $record = DB::table('offense_records')->where('id', $id)->first();
        
        if ($record) {
            // Restore merit to student (add back the demerit)
            DB::table('students')
                ->where('id', $record->student_id)
                ->increment('merit_points', $record->demerit);
            
            // Delete the record
            DB::table('offense_records')->where('id', $id)->delete();
            
            return redirect()->back()->with('success', 'Offense record deleted successfully.');
        }
        
        return redirect()->back()->with('error', 'Record not found.');
    }
}
