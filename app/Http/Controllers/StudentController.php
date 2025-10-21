<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Student;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query(); 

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

        $students = $query->get();
        $count = $students->count();

        // kalau AJAX request, bagi balik partial view je
        if ($request->ajax()) {
            return view('student.partials.table-body', compact('students'))->render();
        }

        // kalau normal, bagi view penuh
        return view('student.index', compact('students', 'count'));
    }

    public function ajaxList(Request $request)
    {
        $query = Student::query();

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('ic', 'like', "%{$search}%")
                ->orWhere('class', 'like', "%{$search}%")
                ->orWhere('kohort', 'like', "%{$search}%");
            });
        }

        if ($request->sort === 'asc' || $request->sort === 'desc') {
            $query->orderBy('name', $request->sort);
        }

        $students = $query->get();

        // return partial view sahaja
        return response()->view('student.partials.table-body', compact('students'));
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
            'removed_by' => auth()->id(),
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
            $header = fgetcsv($handle);

            while (($row = fgetcsv($handle)) !== false) {
                $data = array_combine($header, $row);

                Student::updateOrCreate(
                    ['ic' => $data['ic']], // ni ikut ic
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
