<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Offense;
use App\Models\Contribution;
use App\Models\OffenseRecord;
use App\Models\ContributionRecord;
use Illuminate\Support\Facades\Auth;

class AssignController extends Controller
{
    public function index(Request $request)
    {
        $studentIds = $request->input('students', []);
        $students = Student::whereIn('id', $studentIds)->get();

        $offenses = Offense::all();
        $contributions = Contribution::all();

        return view('assign', compact('students', 'offenses', 'contributions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:offense,contribution',
            'records' => 'required|array',
            'records.*.student_id' => 'required|exists:students,id',
            'records.*.item_id' => 'required|integer',
            'records.*.description' => 'nullable|string',
        ]);


        $userId = Auth::id();

        foreach ($validated['records'] as $record) {
            if ($validated['type'] === 'offense') {
                $offense = Offense::findOrFail($record['item_id']);
                OffenseRecord::create([
                    'student_id' => $record['student_id'],
                    'offense_id' => $offense->id,
                    'demerit' => $offense->demerit,
                    'description' => $record['description'] ?? null,
                    'assigned_by' => $userId,
                ]);
            } else {
                $contribution = Contribution::findOrFail($record['item_id']);
                ContributionRecord::create([
                    'student_id' => $record['student_id'],
                    'contribution_id' => $contribution->id,
                    'merit' => $contribution->merit,
                    'description' => $record['description'] ?? null,
                    'assigned_by' => $userId,
                ]);
            }
        }

        return redirect()->route('students')->with('success', 'Assignment berjaya disimpan!');
    }

    public function select(Request $request)
    {
        $ids = explode(',', $request->query('ids', ''));
        $students = Student::whereIn('id', $ids)->get();

        $offenses = Offense::all();
        $contributions = Contribution::all();

        return view('assign.select', compact('students', 'ids', 'offenses', 'contributions'));
    }

    public function confirm(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:contribution,offense',
            'item_id' => 'required|integer',
            'student_ids' => 'required',
            'description' => 'nullable|string'
        ]);

        $studentIds = is_array($validated['student_ids'])
            ? $validated['student_ids']
            : explode(',', $validated['student_ids']);

        $type = $validated['type'];
        $itemId = $validated['item_id'];
        $description = $validated['description'] ?? null;

        if ($type === 'contribution') {
            $contribution = \App\Models\Contribution::findOrFail($itemId);
            foreach ($studentIds as $id) {
                \DB::table('contribution_records')->insert([
                    'student_id' => $id,
                    'contribution_id' => $itemId,
                    'merit' => $contribution->merit,
                    'description' => $description,
                    'assigned_by' => auth()->id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                Student::where('id', $id)->increment('merit_points', $contribution->merit);
            }
        } else {
            $offense = \App\Models\Offense::findOrFail($itemId);
            foreach ($studentIds as $id) {
                \DB::table('offense_records')->insert([
                    'student_id' => $id,
                    'offense_id' => $itemId,
                    'demerit' => $offense->demerit,
                    'description' => $description,
                    'assigned_by' => auth()->id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                Student::where('id', $id)->decrement('merit_points', $offense->demerit);
            }
        }

        return redirect()->route('students')->with('success', 'Students assigned successfully.');
    }

    public function assignPage($id)
    {
        $student = Student::findOrFail($id);
        return view('assign.personal', compact('student'));
    }

    public function assignPersonal(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $type = $request->type;
        $item_id = $request->item_id;
        $description = $request->description;

        $userId = Auth::id();

        if ($type === 'contribution') {
            $contribution = Contribution::findOrFail($item_id);
            ContributionRecord::create([
                'student_id' => $id,
                'contribution_id' => $contribution->id,
                'merit' => $contribution->merit,
                'description' => $description,
                'assigned_by' => $userId,
            ]);

            $student->increment('merit_points', $contribution->merit);

        } else {
            $offense = Offense::findOrFail($item_id);
            OffenseRecord::create([
                'student_id' => $id,
                'offense_id' => $offense->id,
                'demerit' => $offense->demerit,
                'description' => $description,
                'assigned_by' => $userId,
            ]);

            $student->decrement('merit_points', $offense->demerit);
        }

        return redirect()->route('students.show', [
            'id' => $student->id,
            'name' => urlencode($student->name),
        ])->with('success', ucfirst($type) . ' assigned successfully.');
    }

}
