<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Contribution') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- Search + Filter Row -->
                    <div class="flex justify-between items-center pb-4 flex-wrap gap-4">
                        <div class="flex gap-2">
                            <form class="flex items-center gap-2 w-full sm:w-auto" method="GET" action="{{ route('contribution') }}">
                                @csrf
                                <input 
                                    class="form-control rounded-lg w-full sm:w-96" 
                                    type="search" 
                                    name="search" 
                                    placeholder="{{ __('Search contribution') }}" 
                                    aria-label="Search" 
                                    value="{{ request('search') }}"> 
                                <button class="btn btn-success" type="submit">Search</button>
                                <a href="{{ route('contribution') }}">
                                    <button class="btn btn-success" type="button">All</button>
                                </a>
                            </form>
                        </div>

                        <div class="flex gap-2">
                            @if (Auth::user() && Auth::user()->role === 'admin')
                                <a href="{{ route('contribution.add') }}">
                                    <button class="btn btn-primary">{{ __('Add Contribution') }}</button>
                                </a>
                            @endif

                            <button class="btn btn-secondary" onclick="printTable()">Print Table</button>

                            <form class="flex items-center gap-2 w-full sm:w-auto" method="GET" action="{{ route('contribution') }}">
                                @csrf
                                <select 
                                    class="form-control rounded-lg w-full sm:w-64" 
                                    id="sort" 
                                    name="sort"
                                    onchange="sortContributions()">
                                    <option value="highest">Merit (Highest to Lowest)</option>
                                    <option value="lowest">Merit (Lowest to Highest)</option>
                                </select>
                            </form>
                        </div>
                    </div>

                    <!-- Result Count -->
                    <div class="flex justify-between items-center pb-4 flex-wrap gap-4">
                        <span class="text-gray-600">{{ $count }} Result Shown</span>
                    </div>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table id="contributionTable" class="table table-striped min-w-full">
                            <thead>
                                <tr>
                                    <th scope="col" class="text-center">{{ __('No.') }}</th>
                                    <th scope="col" class="text-center">{{ __('Contribution') }}</th>
                                    <th scope="col" class="text-center">{{ __('Merit Points') }}</th>
                                    @if (Auth::user() && Auth::user()->role === 'admin')
                                        <th scope="col" class="text-center action-col">{{ __('Action') }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody id="contribution-list">
                                @foreach ($contributes as $contribute)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="text-center">{{ $contribute->contribute_type }}</td>
                                        <td class="text-center">{{ $contribute->merit }}</td>
                                        @if (Auth::user() && Auth::user()->role === 'admin')
                                        <td class="text-center action-col">
                                            <form action="{{ route('contribution.destroy', $contribute) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this contribution?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                
                                                <a href="{{ route('contribution.edit', $contribute) }}">
                                                    <button type="button" class="btn btn-primary">{{ __('Edit') }}</button>
                                                </a>

                                                <button type="submit" class="btn btn-danger">{{ __('Delete') }}</button>
                                            </form>
                                        </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<style>
    @media print {
        body * {
            visibility: hidden;
        }

        #contributionTable, #contributionTable * {
            visibility: visible;
        }

        .action-col {
            display: none;
        }

        #contributionTable {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            background: white;
        }
    }
</style>

<script>
    function sortContributions() {
        const sortOrder = document.getElementById('sort').value;
        const tableBody = document.getElementById('contribution-list');
        const rows = Array.from(tableBody.querySelectorAll('tr'));

        rows.sort((a, b) => {
            const meritA = parseInt(a.cells[2].innerText);
            const meritB = parseInt(b.cells[2].innerText);
            return sortOrder === 'highest' ? meritB - meritA : meritA - meritB;
        });

        rows.forEach(row => tableBody.appendChild(row));
    }

    function printTable() {
        window.print();
    }
</script>
