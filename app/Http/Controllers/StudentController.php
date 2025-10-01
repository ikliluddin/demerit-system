<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Student;

class StudentController extends Controller
{
    //
    public function index(Request $request)
    {
        $query = Student::query();

        // Search
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function ($subQuery) use ($searchTerm) {
                $subQuery->where('ic', 'like', '%' . $searchTerm . '%')
                        ->orWhere('name', 'like', '%' . $searchTerm . '%')
                        ->orWhere('class', 'like', '%' . $searchTerm . '%');
            });
        }

        // Sorting & Filtering
        if ($request->has('sort')) {
            $query->orderBy('merit_points', $request->sort);
        }

        if ($request->filter == 'top10') {
            $query->orderBy('merit_points', 'desc')->limit(10);
        } elseif ($request->filter == 'bottom10') {
            $query->orderBy('merit_points', 'asc')->limit(10);
        }

        $students = $query->get();
        $count = $students->count();

        return view('student.index', compact('students', 'count'));
    }

    public function show($id, $name)
    {
        $student = Student::where('id', $id)->where('name', urldecode($name))->firstOrFail();
        return view('student.personal', compact('student'));
    }

    public function remove($id)
    {
        $student = Student::findOrFail($id);
        
        DB::table('removed_students')->insert([
            'name' => $student->name,
            'ic' => $student->ic,
            'gender' => $student->gender,
            'kohort' => $student->kohort,
            'class' => $student->class,
            'merit_points' => $student->merit_points,
            'removed_by' => auth()->id(), // Assuming you have a user authentication system
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        $student->delete();
        
        return redirect()->route('students')->with('success', 'Student removed successfully.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        if (($handle = fopen($request->file('file'), 'r')) !== false) {
            $header = fgetcsv($handle); // ambil nama column dari header CSV

            while (($row = fgetcsv($handle)) !== false) {
                $data = array_combine($header, $row);

                Student::updateOrCreate(
                    ['ic' => $data['ic']], // unik ikut IC
                    [
                        'name'   => $data['name'],
                        'gender' => $data['gender'],
                        'kohort' => $data['kohort'],
                        'class'  => $data['class'],
                        'merit_points' => $data['merit_points'] ?? 50,
                    ]
                );
            }
            fclose($handle);
        }

        return redirect()->back()->with('success', 'Students imported successfully!');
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

    public function groupByKohort()
    {
        $grouped = Student::all()->groupBy('kohort');
        return view('student.grouped', compact('grouped'));
    }

}
