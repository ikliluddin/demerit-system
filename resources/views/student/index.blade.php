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
                            <form id="searchForm" class="flex items-center gap-2 w-full sm:w-auto" method="GET">
                                @csrf
                                <input 
                                    class="form-control rounded-lg w-full sm:w-96" 
                                    type="search" 
                                    name="search" 
                                    placeholder="{{ __('Search by IC, Name, Class or Kohort') }}"
                                    aria-label="Search" 
                                    value="{{ request('search') }}"> 
                                <button class="btn btn-success" type="submit">Search</button>
                            </form>
                            <button id="resetBtn" class="btn btn-success">All</button>
                        </div>

                        <div class="flex gap-2 items-center">
                            {{-- Select Button --}}
                            <button id="selectModeBtn" class="btn btn-primary" type="button">
                                Select
                            </button>

                            {{-- Add Student Dropdown --}}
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
                                    <li><a class="dropdown-item sort-link" href="{{ route('students', ['sort' => 'asc']) }}">Sort Ascending</a></li>
                                    <li><a class="dropdown-item sort-link" href="{{ route('students', ['sort' => 'desc']) }}">Sort Descending</a></li>
                                    <li><a class="dropdown-item sort-link" href="{{ route('students', ['filter' => 'top10']) }}">Top 10</a></li>
                                    <li><a class="dropdown-item sort-link" href="{{ route('students', ['filter' => 'bottom10']) }}">Bottom 10</a></li>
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
                            <tbody id="studentTableBody">
                                @include('student.partials.table-body', ['students' => $students])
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
                        <input type="text" name="gender" class="form-control mb-2" placeholder="Gender 'L' or 'P'" required>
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

    {{-- SCRIPT --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const selectBtn = document.getElementById("selectModeBtn");
            const searchForm = document.getElementById("searchForm");
            const resetBtn = document.getElementById("resetBtn");
            const tableBody = document.getElementById("studentTableBody");
            let inSelectMode = false;
            let selectedIds = new Set();

            // Action buttons container
            const actionContainer = document.createElement("div");
            actionContainer.classList.add("flex", "gap-2", "items-center", "mt-3");
            actionContainer.style.display = "none";

            const assignBtn = document.createElement("button");
            assignBtn.className = "btn btn-warning";
            assignBtn.textContent = "Assign";

            const deleteBtn = document.createElement("button");
            deleteBtn.className = "btn btn-danger";
            deleteBtn.textContent = "Delete";

            const selectAllBtn = document.createElement("button");
            selectAllBtn.className = "btn btn-secondary";
            selectAllBtn.textContent = "Select All";

            actionContainer.append(selectAllBtn, assignBtn, deleteBtn);

            const buttonGroup = selectBtn.closest("div.flex.gap-2.items-center");
            buttonGroup.parentNode.insertBefore(actionContainer, buttonGroup.nextSibling);

            // Toggle select mode
            selectBtn.addEventListener("click", function () {
                inSelectMode = !inSelectMode;
                const rows = document.querySelectorAll("#userTable tbody tr");
                selectedIds.clear();

                if (inSelectMode) {
                    selectBtn.textContent = "Cancel";
                    actionContainer.style.display = "flex";
                    rows.forEach(row => {
                        const id = row.querySelector("th").textContent.trim();
                        const checkbox = document.createElement("input");
                        checkbox.type = "checkbox";
                        checkbox.classList.add("row-select");
                        checkbox.dataset.id = id;
                        checkbox.addEventListener("change", function () {
                            if (this.checked) selectedIds.add(this.dataset.id);
                            else selectedIds.delete(this.dataset.id);
                        });
                        const firstCell = row.querySelector("th");
                        if (!firstCell.querySelector(".row-select")) firstCell.prepend(checkbox);
                    });
                } else {
                    selectBtn.textContent = "Select";
                    actionContainer.style.display = "none";
                    document.querySelectorAll(".row-select").forEach(c => c.remove());
                }
            });

            // Select All button logic
            selectAllBtn.addEventListener("click", function () {
                const checkboxes = document.querySelectorAll(".row-select");
                const allChecked = [...checkboxes].every(cb => cb.checked);
                checkboxes.forEach(cb => {
                    cb.checked = !allChecked;
                    if (cb.checked) selectedIds.add(cb.dataset.id);
                    else selectedIds.delete(cb.dataset.id);
                });
            });

            assignBtn.addEventListener("click", function () {
                if (selectedIds.size === 0) return alert("Please select at least one student.");
                alert("Assign clicked for IDs: " + Array.from(selectedIds).join(", "));
            });

            deleteBtn.addEventListener("click", function () {
                if (selectedIds.size === 0) return alert("Please select at least one student.");
                if (confirm("Are you sure you want to delete selected students?")) {
                    alert("Delete clicked for IDs: " + Array.from(selectedIds).join(", "));
                }
            });

            // --- AJAX Search ---
            searchForm.addEventListener("submit", async function (e) {
                e.preventDefault();
                const params = new URLSearchParams(new FormData(this));
                const response = await fetch("{{ route('students.ajax') }}?" + params.toString(), {
                    headers: { "X-Requested-With": "XMLHttpRequest" }
                });

                const html = await response.text();
                console.log(html); // debug
                tableBody.innerHTML = html;
            });

            // Reset Button
            resetBtn.addEventListener("click", async function () {
                const response = await fetch("{{ route('students.ajax') }}", {
                    headers: { "X-Requested-With": "XMLHttpRequest" }
                });
                const html = await response.text();
                tableBody.innerHTML = html;
            });

            // AJAX Sort / Filter
            document.querySelectorAll(".sort-link").forEach(link => {
                link.addEventListener("click", async function (e) {
                    e.preventDefault();
                    const url = new URL(this.href);
                    const response = await fetch("{{ route('students.ajax') }}?" + url.searchParams.toString(), {
                        headers: { "X-Requested-With": "XMLHttpRequest" }
                    });
                    const html = await response.text();
                    tableBody.innerHTML = html;
                });
            });
        });
    </script>
</x-app-layout>
