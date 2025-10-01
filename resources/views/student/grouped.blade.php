<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Students Grouped by Kohort') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($grouped as $kohort => $students)
                    <div class="bg-white p-4 shadow rounded">
                        <h3 class="font-bold text-lg mb-2">Kohort: {{ $kohort }}</h3>
                        <ul>
                            @foreach($students as $student)
                                <li>{{ $student->name }} ({{ $student->merit_points }} pts)</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
