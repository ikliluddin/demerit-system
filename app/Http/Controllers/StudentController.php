<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Student;
use App\Models\Contribution;
use App\Models\ContributionRecord;
use App\Models\Offense;
use App\Models\OffenseRecord;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query(); 

        // Filters
        if ($request->filled('kohort')) {
            $query->where('kohort', $request->kohort);
        }

        if ($request->filled('class')) {
            $query->where('class', $request->class);
        }

        if ($request->filled('merit_min')) {
            $query->where('merit_points', '>=', (int) $request->merit_min);
        }

        if ($request->filled('merit_max')) {
            $query->where('merit_points', '<=', (int) $request->merit_max);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('ic', 'like', "%{$search}%")
                ->orWhere('class', 'like', "%{$search}%")
                ->orWhere('kohort', 'like', "%{$search}%");
            });
        }

        if ($request->has('sort')) {
            $query->orderBy('name', $request->sort === 'desc' ? 'desc' : 'asc');
        }

        $students = $query->paginate(100);
        $count = $students->total();

        $kohorts = Student::select('kohort')->distinct()->orderBy('kohort')->pluck('kohort');
        $classes = Student::select('class')->distinct()->orderBy('class')->pluck('class');

        if ($request->ajax()) {
            return response()->json([
                'html' => view('student.partials.table-body', compact('students'))->render(),
                'pagination' => view('student.partials.pagination', compact('students'))->render(),
                'count' => $count,
            ]);
        }

        return view('student.index', compact('students', 'count', 'kohorts', 'classes'));
    }

    public function show($id)
    {
        $student = Student::findOrFail($id);

        $offenseRecords = OffenseRecord::with(['offense', 'assignedBy'])
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        $offenseRecordsDeleted = OffenseRecord::onlyTrashed()
            ->with(['offense', 'assignedBy'])
            ->where('student_id', $student->id)
            ->latest('deleted_at')
            ->get();

        $contributionRecords = ContributionRecord::with(['contribution', 'assignedBy'])
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        $contributionRecordsDeleted = ContributionRecord::onlyTrashed()
            ->with(['contribution', 'assignedBy'])
            ->where('student_id', $student->id)
            ->latest('deleted_at')
            ->get();

        return view('student.personal', compact(
            'student',
            'offenseRecords',
            'offenseRecordsDeleted',
            'contributionRecords',
            'contributionRecordsDeleted'
        ));
    }

    /**
     * Public: submit IC to view student profile (no login). Redirects to read-only view.
     */
    public function viewByIc(Request $request)
    {
        $request->validate(['ic' => 'required|string|max:255'], ['ic.required' => 'Sila masukkan No. IC pelajar.']);

        $student = Student::where('ic', $request->ic)->first();

        if (!$student) {
            return redirect()->route('welcome')->with('error', 'Pelajar dengan No. IC ini tidak dijumpai.');
        }

        return redirect()->route('student.public.view', ['id' => $student->id]);
    }

    /**
     * Public: read-only student profile page (no login, no actions).
     */
    public function showPublic($id)
    {
        $student = Student::findOrFail($id);

        $offenseRecords = OffenseRecord::with(['offense', 'assignedBy'])
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        $offenseRecordsDeleted = OffenseRecord::onlyTrashed()
            ->with(['offense', 'assignedBy'])
            ->where('student_id', $student->id)
            ->latest('deleted_at')
            ->get();

        $contributionRecords = ContributionRecord::with(['contribution', 'assignedBy'])
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        $contributionRecordsDeleted = ContributionRecord::onlyTrashed()
            ->with(['contribution', 'assignedBy'])
            ->where('student_id', $student->id)
            ->latest('deleted_at')
            ->get();

        return view('student.public-personal', compact(
            'student',
            'offenseRecords',
            'offenseRecordsDeleted',
            'contributionRecords',
            'contributionRecordsDeleted'
        ));
    }

    public function exportPdf($id)
    {
        $student = Student::findOrFail($id);

        $offenseRecords = DB::table('offense_records')
            ->join('offenses', 'offense_records.offense_id', '=', 'offenses.id')
            ->leftJoin('users', 'offense_records.assigned_by', '=', 'users.id')
            ->where('offense_records.student_id', $student->id)
            ->whereNull('offense_records.deleted_at')
            ->select(
                'offense_records.id',
                'offenses.offense_type',
                'offense_records.demerit',
                'offense_records.description',
                'offense_records.created_at',
                'users.name as assigned_by'
            )
            ->orderBy('offense_records.created_at', 'desc')
            ->get();

        $contributionRecords = DB::table('contribution_records')
            ->join('contributions', 'contribution_records.contribution_id', '=', 'contributions.id')
            ->leftJoin('users', 'contribution_records.assigned_by', '=', 'users.id')
            ->where('contribution_records.student_id', $student->id)
            ->whereNull('contribution_records.deleted_at')
            ->select(
                'contribution_records.id',
                'contributions.contribute_type',
                'contribution_records.merit',
                'contribution_records.description',
                'contribution_records.created_at',
                'users.name as assigned_by'
            )
            ->orderBy('contribution_records.created_at', 'desc')
            ->get();

        $pdf = Pdf::loadView('student.personal-pdf', [
            'student' => $student,
            'offenseRecords' => $offenseRecords,
            'contributionRecords' => $contributionRecords,
            'generatedAt' => now(),
        ])->setPaper('A4', 'portrait');

        return $pdf->download('student-' . $student->id . '-personal-data.pdf');
    }

    // public function import(Request $request)
    // {
    //     $request->validate([
    //         'file' => 'required|mimes:csv,txt'
    //     ]);

    //     if (($handle = fopen($request->file('file'), 'r')) !== false) {
    //         $header = fgetcsv($handle);

    //         while (($row = fgetcsv($handle)) !== false) {
    //             $data = array_combine($header, $row);

    //             Student::updateOrCreate(
    //                 ['ic' => $data['ic']], // ni ikut ic
    //                 [
    //                     'name'   => $data['name'],
    //                     'gender' => $data['gender'],
    //                     'kohort' => $data['kohort'],
    //                     'class'  => $data['class'],
    //                     'merit_points' => $data['merit_points'] ?? 50,
    //                 ]
    //             );
    //         }
    //         fclose($handle);
    //     }

    //     return redirect()->back()->with('success', 'Students imported successfully!');
    // }


    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        $file = $request->file('file');

        if (($handle = fopen($file->getRealPath(), 'r')) === false) {
            return redirect()->back()->with('error', 'Unable to open CSV file.');
        }

        // Read CSV header
        $header = fgetcsv($handle);

        if (!$header) {
            fclose($handle);

            return redirect()->back()->with('error', 'CSV file is empty.');
        }

        // Clean header
        $header = array_map(function ($value) {
            $value = preg_replace('/^\xEF\xBB\xBF/', '', $value);
            return strtolower(trim($value));
        }, $header);

        // Support different header names
        // $aliases = [
        //     'ic' => ['ic', 'no ic', 'no. ic', 'kad pengenalan'],
        //     'name' => ['name', 'nama'],
        //     'gender' => ['gender', 'jantina'],
        //     'kohort' => ['kohort', 'cohort'],
        //     'class' => ['class', 'kelas'],
        //     'merit_points' => ['merit_points', 'merit points', 'mata merit'],
        // ];

        $aliases = [
            'ic' => ['ic', 'no ic', 'no. ic', 'kad pengenalan'],
            'name' => ['name', 'nama'],
            'gender' => ['gender', 'jantina'],
            'kohort' => ['kohort', 'cohort'],
            'class' => ['class', 'kelas'],
            'merit_points' => ['merit_points', 'merit points', 'mata merit'],
        ];

        // Standardize header names
        foreach ($header as $index => $column) {
            foreach ($aliases as $standard => $names) {
                if (in_array($column, $names)) {
                    $header[$index] = $standard;
                    break;
                }
            }
        }

        // Check required columns
        $required = ['ic', 'name', 'gender', 'kohort', 'class'];

        $missing = array_diff($required, $header);

        if (!empty($missing)) {
            fclose($handle);

            return redirect()->back()->with(
                'error',
                'Missing CSV columns: ' . implode(', ', $missing)
            );
        }

        $imported = 0;
        $skipped = 0;

        while (($row = fgetcsv($handle)) !== false) {

            // Skip empty rows
            if (count(array_filter($row, fn($value) => trim($value) !== '')) === 0) {
                continue;
            }

            // Prevent array_combine errors
            if (count($header) !== count($row)) {
                $skipped++;
                continue;
            }

            $data = array_combine($header, $row);

            // Clean values
            $data = array_map(function ($value) {
                return is_string($value) ? trim($value) : $value;
            }, $data);

            // Check required data
            if (
                empty($data['ic']) ||
                empty($data['name']) ||
                empty($data['gender']) ||
                empty($data['kohort']) ||
                empty($data['class'])
            ) {
                $skipped++;
                continue;
            }

            // Insert or update student based on IC
            Student::updateOrCreate(
                ['ic' => $data['ic']],
                [
                    'name' => $data['name'],
                    'gender' => $data['gender'],
                    'kohort' => $data['kohort'],
                    'class' => $data['class'],
                    'merit_points' => $data['merit_points'] ?? 50,
                ]
            );

            $imported++;
        }

        fclose($handle);

        return redirect()->back()->with(
            'success',
            "Import completed! {$imported} students processed. {$skipped} rows skipped."
        );
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'ic' => 'required|string|max:255|unique:students,ic',
            'gender' => 'required|string|max:10',
            'kohort' => 'required|string|max:10',
            'class' => 'required|string|max:50',
            'merit_points' => 'nullable|integer',
        ]);

        Student::create([
            'name' => $request->name,
            'ic' => $request->ic,
            'gender' => $request->gender,
            'kohort' => $request->kohort,
            'class' => $request->class,
            'merit_points' => $request->merit_points ?? 50,
        ]);

        return redirect()->route('students')->with('success', 'Student added successfully.');
    }

    public function remove($id)
    {
        $student = Student::findOrFail($id);
        
        // Prevent duplicate IC constraint errors by upserting into removed_students
        DB::table('removed_students')->updateOrInsert(
            ['ic' => $student->ic],
            [
                'name' => $student->name,
                'gender' => $student->gender,
                'kohort' => $student->kohort,
                'class' => $student->class,
                'merit_points' => $student->merit_points,
                'removed_by' => auth()->id(),
                'created_at' => now(),
                'updated_at' => now()
            ]
        );
        
        $student->delete();
        
        return redirect()->route('students')->with('success', 'Student removed successfully.');
    }

    public function removeMultiple(Request $request)
    {
        $ids = $request->ids;

        if (!$ids || !is_array($ids)) {
            return response()->json(['success' => false, 'message' => 'No IDs provided']);
        }

        $students = Student::whereIn('id', $ids)->get();

        if ($students->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'No students found']);
        }

        foreach ($students as $student) {
            // Upsert into removed_students to avoid duplicate IC errors
            DB::table('removed_students')->updateOrInsert(
                ['ic' => $student->ic],
                [
                    'name' => $student->name,
                    'gender' => $student->gender,
                    'kohort' => $student->kohort,
                    'class' => $student->class,
                    'merit_points' => $student->merit_points,
                    'removed_by' => auth()->id(),
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );

            // Delete dari students
            $student->delete();
        }

        return response()->json(['success' => true]);
    }

    // public function assignPage($id)
    // {
    //     $student = Student::findOrFail($id);
    //     return view('assign.personal', compact('student'));
    // }

    // public function assignPersonal(Request $request, $id)
    // {
    //     $student = Student::findOrFail($id);
    //     $type = $request->input('type');
    //     $item_id = $request->input('item_id');
    //     $description = $request->input('description');

    //     if ($type === 'contribution') {
    //         $contribution = Contribution::findOrFail($item_id);
    //         $student->merit_points += $contribution->merit;
    //         $student->save();

    //         ContributionRecord::create([
    //             'student_id' => $student->id,
    //             'contribution_id' => $contribution->id,
    //             'merit' => $contribution->merit,
    //             'description' => $description,
    //             'assigned_by' => auth()->id(),
    //         ]);
    //     } elseif ($type === 'offense') {
    //         $offense = Offense::findOrFail($item_id);
    //         $student->merit_points -= $offense->demerit;
    //         $student->save();

    //         OffenseRecord::create([
    //             'student_id' => $student->id,
    //             'offense_id' => $offense->id,
    //             'demerit' => $offense->demerit,
    //             'description' => $description,
    //             'assigned_by' => auth()->id(),
    //         ]);
    //     }

    //     return redirect()->route('students.show', [
    //         'id' => $student->id,
    //         'name' => urlencode($student->name),
    //     ])->with('success', ucfirst($type) . ' assigned successfully.');
    // }

    public function deleteOffense($id)
    {
        $record = OffenseRecord::findOrFail($id);
        $student = $record->student;

        $student->merit_points += $record->demerit;
        $student->save();

        $record->deleted_by = auth()->id();
        $record->save();
        $record->delete();
        $this->logAudit('offense', $record->id, $student->id, 'deleted', $record->demerit);

        return back()->with('success', 'Offense record deleted & merit restored successfully.');
    }

    public function deleteContribution($id)
    {
        $record = ContributionRecord::findOrFail($id);
        $student = $record->student;

        $student->merit_points -= $record->merit;
        $student->save();

        $record->deleted_by = auth()->id();
        $record->save();
        $record->delete();
        $this->logAudit('contribution', $record->id, $student->id, 'deleted', -$record->merit);

        return back()->with('success', 'Contribution record deleted & merit adjusted successfully.');
    }

    public function restoreOffense($id)
    {
        $record = OffenseRecord::onlyTrashed()->findOrFail($id);
        $student = $record->student;

        $student->merit_points -= $record->demerit;
        $student->save();

        $record->restore();
        $this->logAudit('offense', $record->id, $student->id, 'restored', -$record->demerit);

        return back()->with('success', 'Offense record restored & merit updated.');
    }

    public function restoreContribution($id)
    {
        $record = ContributionRecord::onlyTrashed()->findOrFail($id);
        $student = $record->student;

        $student->merit_points += $record->merit;
        $student->save();

        $record->restore();
        $this->logAudit('contribution', $record->id, $student->id, 'restored', $record->merit);

        return back()->with('success', 'Contribution record restored & merit updated.');
    }

    private function logAudit(string $type, int $recordId, int $studentId, string $action, int $delta = 0): void
    {
        DB::table('record_audits')->insert([
            'record_type' => $type,
            'record_id' => $recordId,
            'student_id' => $studentId,
            'user_id' => auth()->id(),
            'action' => $action,
            'points_delta' => $delta,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
