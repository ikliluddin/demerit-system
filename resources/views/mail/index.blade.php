<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mail (Low Merit Alerts)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="text-2xl font-semibold">Low Merit Notifications</h3>
                            <p class="text-gray-600 text-sm">Students with merit ≤ 20.</p>
                        </div>
                        <span class="px-3 py-1 rounded bg-red-100 text-red-700 text-sm font-semibold">{{ $count }} new</span>
                    </div>

                    @if($lowMeritStudents->count() > 0)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="text-center">Name</th>
                                        <th class="text-center">IC</th>
                                        <th class="text-center">Kohort</th>
                                        <th class="text-center">Class</th>
                                        <th class="text-center">Merit</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lowMeritStudents as $student)
                                        <tr>
                                            <td class="text-center">{{ $student->name }}</td>
                                            <td class="text-center">{{ $student->ic }}</td>
                                            <td class="text-center">{{ $student->kohort }}</td>
                                            <td class="text-center">{{ $student->class }}</td>
                                            <td class="text-center text-red-600 fw-bold">{{ $student->merit_points }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('students.show', ['id' => $student->id, 'name' => urlencode($student->name)]) }}" class="btn btn-primary btn-sm">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-600">No low merit notifications.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

