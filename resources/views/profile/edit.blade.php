<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- Personal Info and Stats --}}
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">

                {{-- Personal Info --}}
                <div class="bg-white shadow-sm sm:rounded-lg md:col-span-6">
                    <div class="p-6">
                        <h3 class="text-2xl font-semibold mb-3">Personal Information</h3>

                        <p><strong>Name:</strong> {{ $user->name }}</p>
                        <p><strong>IC:</strong> {{ $user->ic }}</p>
                        <p><strong>Email:</strong> {{ $user->email }}</p>

                        <p>
                            <strong>Role:</strong>
                            {{ $user->role === 'admin' ? 'Admin' : 'User' }}
                        </p>
                    </div>
                </div>

                {{-- Merit Given --}}
                <div class="bg-white shadow-sm sm:rounded-lg md:col-span-3 flex items-center justify-center">
                    <div class="p-6 text-center">
                        <h3 class="text-2xl font-semibold mb-3">Merit Given</h3>
                        <p class="text-4xl font-bold text-blue-600">{{ $totalMeritGiven }}</p>
                    </div>
                </div>

                {{-- Merit Deducted --}}
                <div class="bg-white shadow-sm sm:rounded-lg md:col-span-3 flex items-center justify-center">
                    <div class="p-6 text-center">
                        <h3 class="text-2xl font-semibold mb-3">Merit Deducted</h3>
                        <p class="text-4xl font-bold text-red-600">{{ $totalMeritDeducted }}</p>
                    </div>
                </div>

            </div>

            {{-- Contribution Assigned --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900" x-data="{ open: true }">
                    <div @click="open = !open" class="flex justify-between items-center cursor-pointer">
                        <h3 class="text-2xl font-semibold">{{ __('Contribution Assigned') }}</h3>
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-6 w-6 transform transition-transform duration-200"
                             :class="open ? 'rotate-180' : ''"
                             viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                  d="M5.23 7.21a.75.75 0 011.06-.02L10 10.16l3.71-3.03a.75.75 0 011.04 1.08l-4.24 3.47a.75.75 0 01-1.04 0L5.23 8.27a.75.75 0 01-.02-1.06z"
                                  clip-rule="evenodd" />
                        </svg>
                    </div>

                    <div x-show="open" class="mt-4 space-y-2">
                        @if ($contributions->isEmpty())
                            <p class="text-gray-600">No contributions found.</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="min-w-full border border-gray-300 text-sm">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-2 border">#</th>
                                            <th class="px-4 py-2 border">Student</th>
                                            <th class="px-4 py-2 border">Contribution</th>
                                            <th class="px-4 py-2 border">Merit</th>
                                            <th class="px-4 py-2 border">Description</th>
                                            <th class="px-4 py-2 border">Date</th>
                                            <th class="px-4 py-2 border">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($contributions as $index => $c)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                                                <td class="px-4 py-2 border">{{ $c->student_name }}</td>
                                                <td class="px-4 py-2 border">{{ $c->contribution_name }}</td>
                                                <td class="px-4 py-2 border text-green-600 font-semibold">+{{ $c->merit }}</td>
                                                <td class="px-4 py-2 border">{{ $c->description ?? '-' }}</td>
                                                <td class="px-4 py-2 border">
                                                    {{ \Carbon\Carbon::parse($c->created_at)->format('d/m/Y') }}
                                                </td>
                                                <td class="px-4 py-2 border">
                                                    <div class="flex gap-2 justify-center">
                                                        <a href="{{ route('students.show', ['id' => $c->student_id, 'name' => urlencode($c->student_name)]) }}" 
                                                           class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs whitespace-nowrap">
                                                            View Student
                                                        </a>
                                                        <form action="{{ route('profile.contribution.delete', $c->record_id) }}" 
                                                              method="POST" 
                                                              onsubmit="return confirm('Delete this contribution record? This will adjust the student\'s merit points.')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs whitespace-nowrap">
                                                                Remove Record
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Offense Assigned --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900" x-data="{ open: true }">
                    <div @click="open = !open" class="flex justify-between items-center cursor-pointer">
                        <h3 class="text-2xl font-semibold">{{ __('Offense Assigned') }}</h3>
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-6 w-6 transform transition-transform duration-200"
                             :class="open ? 'rotate-180' : ''"
                             viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                  d="M5.23 7.21a.75.75 0 011.06-.02L10 10.16l3.71-3.03a.75.75 0 011.04 1.08l-4.24 3.47a.75.75 0 01-1.04 0L5.23 8.27a.75.75 0 01-.02-1.06z"
                                  clip-rule="evenodd" />
                        </svg>
                    </div>

                    <div x-show="open" class="mt-4 space-y-2">
                        @if ($offenses->isEmpty())
                            <p class="text-gray-600">No offenses found.</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="min-w-full border border-gray-300 text-sm">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-2 border">#</th>
                                            <th class="px-4 py-2 border">Student</th>
                                            <th class="px-4 py-2 border">Offense</th>
                                            <th class="px-4 py-2 border">Demerit</th>
                                            <th class="px-4 py-2 border">Description</th>
                                            <th class="px-4 py-2 border">Date</th>
                                            <th class="px-4 py-2 border">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($offenses as $index => $o)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                                                <td class="px-4 py-2 border">{{ $o->student_name }}</td>
                                                <td class="px-4 py-2 border">{{ $o->offense_name }}</td>
                                                <td class="px-4 py-2 border text-red-600 font-semibold">-{{ $o->demerit }}</td>
                                                <td class="px-4 py-2 border">{{ $o->description ?? '-' }}</td>
                                                <td class="px-4 py-2 border">
                                                    {{ \Carbon\Carbon::parse($o->created_at)->format('d/m/Y') }}
                                                </td>
                                                <td class="px-4 py-2 border">
                                                    <div class="flex gap-2 justify-center">
                                                        <a href="{{ route('students.show', ['id' => $o->student_id, 'name' => urlencode($o->student_name)]) }}" 
                                                           class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs whitespace-nowrap">
                                                            View Student
                                                        </a>
                                                        <form action="{{ route('profile.offense.delete', $o->record_id) }}" 
                                                              method="POST" 
                                                              onsubmit="return confirm('Delete this offense record? This will restore the student\'s merit points.')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs whitespace-nowrap">
                                                                Remove Record
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Profile Settings Forms --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>