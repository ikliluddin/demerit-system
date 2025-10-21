<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Students') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Action Bar --}}
                    <div class="flex justify-between items-center pb-4 flex-wrap gap-4">
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <form class="flex items-center gap-2 w-full sm:w-auto" method="GET" action="{{ route('students') }}">
                                @csrf
                                <input 
                                    class="form-control rounded-lg w-full sm:w-96" 
                                    type="search" 
                                    name="search" 
                                    placeholder="{{ __('Search by IC, Name or Class') }}" 
                                    aria-label="Search" 
                                    value="{{ request('search') }}"> 
                                <button class="btn btn-success" type="submit">Search</button>
                            </form>
                            <a href="{{ route('students') }}">
                                <button class="btn btn-success">All</button>
                            </a>
                        </div>

                        <div class="flex gap-2 items-center">
                            {{-- Add Student Dropdown --}}

                            <button class="btn btn-primary" type="button">
                                Select
                            </button>

                            @if (Auth::user() && Auth::user()->role === 'admin')

                                <div class="dropdown">
                                    <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        + Add Student
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#addStudentModal">Add by Form</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#importCsvModal">Add by CSV</a>
                                        </li>
                                    </ul>
                                </div>

                            @endif

                            {{-- Actions Dropdown --}}
                            <div class="dropdown">
                                <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('students', ['sort' => 'asc']) }}">
                                            Sort Ascending
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('students', ['sort' => 'desc']) }}">
                                            Sort Descending
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('students', ['filter' => 'top10']) }}">
                                            Top 10
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('students', ['filter' => 'bottom10']) }}">
                                            Bottom 10
                                        </a>
                                    </li>
                                    {{-- <li>
                                        <a class="dropdown-item" href="{{ route('students.groupByKohort') }}">
                                            Group by Kohort
                                        </a>
                                    </li> --}}
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between items-center pb-4 flex-wrap gap-4">
                        <span class="text-gray-600">{{ $count }} Result Shown</span>
                    </div>

                    {{-- Table --}}
                    <div class="table-responsive">
                        <table id="userTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col" class="text-center">Id</th>
                                    <th scope="col" class="text-center">Name</th>
                                    <th scope="col" class="text-center">Ic</th>
                                    <th scope="col" class="text-center">Gender</th>
                                    <th scope="col" class="text-center">Kohort</th>
                                    <th scope="col" class="text-center">Class</th>
                                    <th scope="col" class="text-center">Merit Points</th>
                                    <th scope="col" class="text-center action-col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($students as $student)
                                    <tr>
                                        <th scope="row" class="text-center">{{ $student->id }}</th>
                                        <td class="text-center">{{ $student->name }}</td>
                                        <td class="text-center">{{ $student->ic }}</td>
                                        <td class="text-center">{{ $student->gender }}</td>
                                        <td class="text-center">{{ $student->kohort }}</td>
                                        <td class="text-center">{{ $student->class }}</td>
                                        <td class="text-center">{{ $student->merit_points }}</td>
                                        <td class="text-center action-col">    
                                            <a href="{{ route('students.show', ['id' => $student->id, 'name' => urlencode($student->name)]) }}">
                                                <button type="button" class="btn btn-primary" style="margin-bottom: 2px;">{{ __('More') }}</button>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Add Student Modal --}}
    <div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('students.store') }}">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addStudentModalLabel">Add Student (Form)</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
                        <input type="text" name="ic" class="form-control mb-2" placeholder="IC without '-'" required>
                        <input type="text" name="gender" class="form-control mb-2" placeholder="Gender 'L' or 'P' " required>
                        <input type="text" name="kohort" class="form-control mb-2" placeholder="Kohort exp: 2023" required>
                        <input type="text" name="class" class="form-control mb-2" placeholder="Class exp: IPD" required>
                        <input type="number" name="merit_points" class="form-control mb-2" placeholder="Merit Points (default 50)">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save Student</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Import CSV Modal --}}
    <div class="modal fade" id="importCsvModal" tabindex="-1" aria-labelledby="importCsvModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('students.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="importCsvModalLabel">Import Students from CSV</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="file" name="file" class="form-control mb-2" accept=".csv" required>
                        <small class="text-muted">Make sure your CSV has headers: name,ic,gender,kohort,class,merit_points</small>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-secondary">Import</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
