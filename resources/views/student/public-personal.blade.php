<x-public-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Profile') }}
            <span class="text-sm font-normal text-gray-500">({{ __('View only') }})</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Personal Info + Merit --}}
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                {{-- Personal Info --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg md:col-span-8">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-2xl font-semibold mb-4">{{ __('Personal Information') }}</h3>
                        <p><strong>Name:</strong> {{ $student->name }}</p>
                        <p><strong>IC:</strong> {{ $student->ic }}</p>
                        <p><strong>Gender:</strong>
                            @if ($student->gender == 'L')
                                Male
                            @elseif ($student->gender == 'P')
                                Female
                            @else
                                -
                            @endif
                        </p>
                        <p><strong>Kohort:</strong> {{ $student->kohort }}</p>
                        <p><strong>Class:</strong> {{ $student->class }}</p>
                    </div>
                </div>

                {{-- Merit Points --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg md:col-span-4 flex items-center justify-center">
                    <div class="p-6 text-gray-900 text-center">
                        <h3 class="text-2xl font-semibold mb-3">{{ __('Merit Points') }}</h3>
                        @if ( $student->merit_points > 20 )
                            <p class="text-4xl font-bold text-blue-600">{{ $student->merit_points }}</p>
                        @else
                            <p class="text-4xl font-bold text-red-600">{{ $student->merit_points }}</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Contribution Record --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6 text-gray-900" x-data="{ open: true }">
                    <div @click="open = !open" class="flex justify-between items-center cursor-pointer">
                        <h3 class="text-2xl font-semibold">{{ __('Contribution Record') }}</h3>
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
                        @if(isset($contributionRecords) && $contributionRecords->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full border border-gray-300 text-sm">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-2 border">#</th>
                                            <th class="px-4 py-2 border">Contribution</th>
                                            <th class="px-4 py-2 border">Merit</th>
                                            <th class="px-4 py-2 border">Description</th>
                                            <th class="px-4 py-2 border">Assigned By</th>
                                            <th class="px-4 py-2 border">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($contributionRecords as $index => $record)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                                                <td class="px-4 py-2 border">{{ $record->contribute_type ?? ($record->contribution->contribute_type ?? '-') }}</td>
                                                <td class="px-4 py-2 border text-green-600 font-semibold">+{{ $record->merit ?? 0 }}</td>
                                                <td class="px-4 py-2 border">{{ $record->description ?? ($record->contribution->description ?? '-') }}</td>
                                                <td class="px-4 py-2 border">{{ $record->assignedBy?->name ?? $record->assigned_by ?? '—' }}</td>
                                                <td class="px-4 py-2 border">
                                                    {{ \Carbon\Carbon::parse($record->created_at)->format('d/m/Y') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-gray-600">{{ __('No contribution record found') }}</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Deleted Contribution Record --}}
            @if(isset($contributionRecordsDeleted) && $contributionRecordsDeleted->count() > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6 text-gray-900" x-data="{ open: false }">
                    <div @click="open = !open" class="flex justify-between items-center cursor-pointer">
                        <h3 class="text-2xl font-semibold">{{ __('Deleted Contribution Record') }}</h3>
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
                        <div class="overflow-x-auto">
                            <table class="min-w-full border border-gray-300 text-sm">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 border">#</th>
                                        <th class="px-4 py-2 border">Contribution</th>
                                        <th class="px-4 py-2 border">Merit</th>
                                        <th class="px-4 py-2 border">Description</th>
                                        <th class="px-4 py-2 border">Assigned By</th>
                                        <th class="px-4 py-2 border">Deleted At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($contributionRecordsDeleted as $index => $record)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                                            <td class="px-4 py-2 border">{{ $record->contribute_type ?? ($record->contribution->contribute_type ?? '-') }}</td>
                                            <td class="px-4 py-2 border text-green-600 font-semibold">+{{ $record->merit ?? 0 }}</td>
                                            <td class="px-4 py-2 border">{{ $record->description ?? ($record->contribution->description ?? '-') }}</td>
                                            <td class="px-4 py-2 border">{{ $record->assignedBy?->name ?? $record->assigned_by ?? '—' }}</td>
                                            <td class="px-4 py-2 border">
                                                {{ \Carbon\Carbon::parse($record->deleted_at)->format('d/m/Y') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Offense Record --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6 text-gray-900" x-data="{ open: true }">
                    <div @click="open = !open" class="flex justify-between items-center cursor-pointer">
                        <h3 class="text-2xl font-semibold">{{ __('Offense Record') }}</h3>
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
                        @if(isset($offenseRecords) && $offenseRecords->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full border border-gray-300 text-sm">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-2 border">#</th>
                                            <th class="px-4 py-2 border">Offense</th>
                                            <th class="px-4 py-2 border">Demerit</th>
                                            <th class="px-4 py-2 border">Description</th>
                                            <th class="px-4 py-2 border">Assigned By</th>
                                            <th class="px-4 py-2 border">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($offenseRecords as $index => $record)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                                                <td class="px-4 py-2 border">{{ $record->offense_type ?? ($record->offense->offense_type ?? '-') }}</td>
                                                <td class="px-4 py-2 border text-red-600 font-semibold">-{{ $record->demerit ?? 0 }}</td>
                                                <td class="px-4 py-2 border">{{ $record->description ?? ($record->offense->description ?? '-') }}</td>
                                                <td class="px-4 py-2 border">{{ $record->assignedBy?->name ?? $record->assigned_by ?? '—' }}</td>
                                                <td class="px-4 py-2 border">
                                                    {{ \Carbon\Carbon::parse($record->created_at)->format('d/m/Y') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-gray-600">{{ __('No offense record found') }}</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Deleted Offense Record --}}
            @if(isset($offenseRecordsDeleted) && $offenseRecordsDeleted->count() > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6 text-gray-900" x-data="{ open: false }">
                    <div @click="open = !open" class="flex justify-between items-center cursor-pointer">
                        <h3 class="text-2xl font-semibold">{{ __('Deleted Offense Record') }}</h3>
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
                        <div class="overflow-x-auto">
                            <table class="min-w-full border border-gray-300 text-sm">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 border">#</th>
                                        <th class="px-4 py-2 border">Offense</th>
                                        <th class="px-4 py-2 border">Demerit</th>
                                        <th class="px-4 py-2 border">Description</th>
                                        <th class="px-4 py-2 border">Assigned By</th>
                                        <th class="px-4 py-2 border">Deleted At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($offenseRecordsDeleted as $index => $record)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                                            <td class="px-4 py-2 border">{{ $record->offense_type ?? ($record->offense->offense_type ?? '-') }}</td>
                                            <td class="px-4 py-2 border text-red-600 font-semibold">-{{ $record->demerit ?? 0 }}</td>
                                            <td class="px-4 py-2 border">{{ $record->description ?? ($record->offense->description ?? '-') }}</td>
                                            <td class="px-4 py-2 border">{{ $record->assignedBy?->name ?? $record->assigned_by ?? '—' }}</td>
                                            <td class="px-4 py-2 border">
                                                {{ \Carbon\Carbon::parse($record->deleted_at)->format('d/m/Y') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Footer: view-only, back to home --}}
            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('welcome') }}" class="btn btn-secondary">{{ __('Back to Home') }}</a>
            </div>
        </div>
    </div>

</x-public-layout>
