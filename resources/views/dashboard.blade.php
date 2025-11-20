<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    @if (session('login_message'))
        <div class="py-7" id="message-container">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('login_message') }}</span>
                </div>
            </div>
        </div>

        <script>
            setTimeout(() => {
                const messageContainer = document.getElementById('message-container');
                if (messageContainer) {
                    messageContainer.style.transition = 'opacity 0.5s';
                    messageContainer.style.opacity = '0';
                    setTimeout(() => messageContainer.remove(), 500);
                }
            }, 3000);
        </script>
    @endif

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Welcome Section --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-bold">
                        {{ __('KVDSAZI Merit Demerit System') }}
                    </h2>
                    <p class="text-gray-600 mt-2">Welcome back, <strong>{{ Auth::user()->name }}</strong>!</p>
                </div>
            </div>

            {{-- Quick Action Section --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <a href="{{ route('students') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-3 rounded-lg text-center font-semibold transition">
                            View Students
                        </a>
                        <a href="{{ route('students', ['mode' => 'select']) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-3 rounded-lg text-center font-semibold transition">
                            Assign Merit/Demerit
                        </a>
                        <a href="{{ route('profile.edit') }}" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-3 rounded-lg text-center font-semibold transition">
                            My Profile
                        </a>
                    </div>
                </div>
            </div>

            {{-- Statistics Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                {{-- Total Students --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <div class="text-gray-500 text-sm font-semibold mb-2">Total Students</div>
                        <div class="text-4xl font-bold text-blue-600">{{ $totalStudents }}</div>
                    </div>
                </div>

                {{-- Total Users --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <div class="text-gray-500 text-sm font-semibold mb-2">Total Users</div>
                        <div class="text-4xl font-bold text-purple-600">{{ $totalUsers }}</div>
                    </div>
                </div>

                {{-- Total Merit Given --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <div class="text-gray-500 text-sm font-semibold mb-2">Total Merit Given</div>
                        <div class="text-4xl font-bold text-green-600">{{ $totalMeritGiven }}</div>
                    </div>
                </div>

                {{-- Total Demerit Given --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <div class="text-gray-500 text-sm font-semibold mb-2">Total Demerit Given</div>
                        <div class="text-4xl font-bold text-red-600">{{ $totalDemeritGiven }}</div>
                    </div>
                </div>
            </div>

            {{-- Your Statistics --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-4">Your Statistics</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="text-gray-600 text-sm">Merit You've Given</div>
                            <div class="text-3xl font-bold text-green-600">{{ $userMeritGiven }}</div>
                        </div>
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <div class="text-gray-600 text-sm">Demerit You've Given</div>
                            <div class="text-3xl font-bold text-red-600">{{ $userDemeritGiven }}</div>
                        </div>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="text-gray-600 text-sm">Total Assignments</div>
                            <div class="text-3xl font-bold text-blue-600">{{ $userTotalAssignments }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Charts Section --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-4">Monthly Trends (Last 6 Months)</h3>
                    <canvas id="monthlyChart" height="80"></canvas>
                </div>
            </div>

            {{-- Top & Bottom Students --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                {{-- Top Students --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-4 text-green-600">🏆 Top 10 Students</h3>
                        @if($topStudents->count() > 0)
                            <div class="space-y-3">
                                @foreach($topStudents as $index => $student)
                                    <div class="flex items-center justify-between bg-green-50 p-3 rounded-lg">
                                        <div class="flex items-center">
                                            <span class="text-2xl font-bold text-gray-400 mr-3">{{ $index + 1 }}</span>
                                            <a href="{{ route('students.show', ['id' => $student->id, 'name' => urlencode($student->name)]) }}" 
                                               class="hover:text-blue-600 font-semibold">
                                                {{ $student->name }}
                                            </a>
                                        </div>
                                        <span class="text-xl font-bold text-green-600">{{ $student->merit_points }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">No students found.</p>
                        @endif
                    </div>
                </div>

                {{-- Bottom Students --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-4 text-red-600">⚠️ Bottom 10 Students</h3>
                        @if($bottomStudents->count() > 0)
                            <div class="space-y-3">
                                @foreach($bottomStudents as $index => $student)
                                    <div class="flex items-center justify-between bg-red-50 p-3 rounded-lg">
                                        <div class="flex items-center">
                                            <span class="text-2xl font-bold text-gray-400 mr-3">{{ $index + 1 }}</span>
                                            <a href="{{ route('students.show', ['id' => $student->id, 'name' => urlencode($student->name)]) }}" 
                                               class="hover:text-blue-600 font-semibold">
                                                {{ $student->name }}
                                            </a>
                                        </div>
                                        <span class="text-xl font-bold text-red-600">{{ $student->merit_points }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">No students found.</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Recent Activities --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Recent Contributions --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6" x-data="{ open: true }">
                        <div @click="open = !open" class="flex justify-between items-center cursor-pointer">
                            <h3 class="text-xl font-semibold text-green-600">Recent Contributions</h3>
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
                            @if($recentContributions->count() > 0)
                                @foreach($recentContributions as $contribution)
                                    <div class="border-l-4 border-green-500 bg-green-50 p-3 rounded">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <a href="{{ route('students.show', ['id' => $contribution->student_id, 'name' => urlencode($contribution->student_name)]) }}" 
                                                   class="font-semibold hover:text-blue-600">
                                                    {{ $contribution->student_name }}
                                                </a>
                                                <p class="text-sm text-gray-600">{{ $contribution->contribution_name }}</p>
                                                <p class="text-xs text-gray-500">by {{ $contribution->assigned_by }}</p>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-green-600 font-bold">+{{ $contribution->merit }}</span>
                                                <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($contribution->created_at)->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-gray-500">No recent contributions.</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Recent Offenses --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6" x-data="{ open: true }">
                        <div @click="open = !open" class="flex justify-between items-center cursor-pointer">
                            <h3 class="text-xl font-semibold text-red-600">Recent Offenses</h3>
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
                            @if($recentOffenses->count() > 0)
                                @foreach($recentOffenses as $offense)
                                    <div class="border-l-4 border-red-500 bg-red-50 p-3 rounded">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <a href="{{ route('students.show', ['id' => $offense->student_id, 'name' => urlencode($offense->student_name)]) }}" 
                                                   class="font-semibold hover:text-blue-600">
                                                    {{ $offense->student_name }}
                                                </a>
                                                <p class="text-sm text-gray-600">{{ $offense->offense_name }}</p>
                                                <p class="text-xs text-gray-500">by {{ $offense->assigned_by }}</p>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-red-600 font-bold">-{{ $offense->demerit }}</span>
                                                <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($offense->created_at)->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-gray-500">No recent offenses.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Chart.js Script --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('monthlyChart').getContext('2d');
        const monthlyData = @json($monthlyData);
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: monthlyData.map(item => item.month),
                datasets: [
                    {
                        label: 'Merit Given',
                        data: monthlyData.map(item => item.merit),
                        backgroundColor: 'rgba(34, 197, 94, 0.7)',
                        borderColor: 'rgba(34, 197, 94, 1)',
                        borderWidth: 2
                    },
                    {
                        label: 'Demerit Given',
                        data: monthlyData.map(item => item.demerit),
                        backgroundColor: 'rgba(239, 68, 68, 0.7)',
                        borderColor: 'rgba(239, 68, 68, 1)',
                        borderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: false
                    }
                }
            }
        });
    </script>
</x-app-layout> 