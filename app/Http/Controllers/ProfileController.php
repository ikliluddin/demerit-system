<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        // Contribution Records (Merit yang diberikan)
        $contributions = DB::table('contribution_records')
            ->join('students', 'contribution_records.student_id', '=', 'students.id')
            ->join('contributions', 'contribution_records.contribution_id', '=', 'contributions.id')
            ->where('contribution_records.assigned_by', $user->id)
            ->select(
                'contribution_records.id as record_id',
                'students.id as student_id',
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
                'offense_records.id as record_id',
                'students.id as student_id',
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

        return view('profile.edit', [
            'user' => $user,
            'contributions' => $contributions,
            'offenses' => $offenses,
            'totalMeritGiven' => $totalMeritGiven,
            'totalMeritDeducted' => $totalMeritDeducted,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Delete contribution record
     */
    public function deleteContribution($id): RedirectResponse
    {
        $record = DB::table('contribution_records')->where('id', $id)->first();
        
        if ($record) {
            // Deduct merit from student
            DB::table('students')
                ->where('id', $record->student_id)
                ->decrement('merit_points', $record->merit);
            
            // Delete the record
            DB::table('contribution_records')->where('id', $id)->delete();
            
            return redirect()->route('profile.edit')->with('success', 'Contribution record deleted successfully.');
        }
        
        return redirect()->route('profile.edit')->with('error', 'Record not found.');
    }

    /**
     * Delete offense record
     */
    public function deleteOffense($id): RedirectResponse
    {
        $record = DB::table('offense_records')->where('id', $id)->first();
        
        if ($record) {
            // Restore merit to student (add back the demerit)
            DB::table('students')
                ->where('id', $record->student_id)
                ->increment('merit_points', $record->demerit);
            
            // Delete the record
            DB::table('offense_records')->where('id', $id)->delete();
            
            return redirect()->route('profile.edit')->with('success', 'Offense record deleted successfully.');
        }
        
        return redirect()->route('profile.edit')->with('error', 'Record not found.');
    }
}