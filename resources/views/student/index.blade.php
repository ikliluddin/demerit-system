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
                        <span id="countDisplay" class="text-gray-600">{{ $count }} Result Shown</span>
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

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const selectBtn = document.getElementById("selectModeBtn");
            const searchForm = document.getElementById("searchForm");
            const resetBtn = document.getElementById("resetBtn");
            const tableBody = document.getElementById("studentTableBody");
            const countDisplay = document.getElementById("countDisplay");
            let inSelectMode = false;
            let selectedIds = new Set();

            console.log('Script loaded');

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

            function updateCountDisplay(count) {
                console.log('updateCountDisplay called - count:', count, 'selected:', selectedIds.size, 'inSelectMode:', inSelectMode);
                if (inSelectMode) {
                    countDisplay.textContent = `${count} Result Shown - ${selectedIds.size} Selected`;
                } else {
                    countDisplay.textContent = `${count} Result Shown`;
                }
            }

            function addCheckboxes() {
                console.log('addCheckboxes called, inSelectMode:', inSelectMode);
                const rows = document.querySelectorAll("#userTable tbody tr");
                console.log('Rows found:', rows.length);
                
                rows.forEach(row => {
                    const firstCell = row.querySelector("th");
                    if (!firstCell) {
                        console.log('No th found in row, skipping');
                        return;
                    }
                    
                    const id = firstCell.textContent.trim();
                    console.log('Processing row with ID:', id);
                    
                    if (firstCell.querySelector(".row-select")) {
                        console.log('Checkbox already exists for ID:', id);
                        return;
                    }
                    
                    const checkbox = document.createElement("input");
                    checkbox.type = "checkbox";
                    checkbox.classList.add("row-select");
                    checkbox.dataset.id = id;
                    
                    if (selectedIds.has(id)) {
                        checkbox.checked = true;
                        console.log('Restored checked state for ID:', id);
                    }
                    
                    checkbox.addEventListener("change", function () {
                        if (this.checked) {
                            selectedIds.add(this.dataset.id);
                        } else {
                            selectedIds.delete(this.dataset.id);
                        }
                        console.log('Selection changed. selectedIds:', Array.from(selectedIds));
                        updateCountDisplay(document.querySelectorAll("#userTable tbody tr").length);
                    });
                    
                    firstCell.prepend(checkbox);
                    console.log('Checkbox added for ID:', id);
                });
            }

            function removeCheckboxes() {
                const checkboxes = document.querySelectorAll(".row-select");
                console.log('Removing', checkboxes.length, 'checkboxes');
                checkboxes.forEach(c => c.remove());
            }

            selectBtn.addEventListener("click", function () {
                inSelectMode = !inSelectMode;
                console.log('=== SELECT MODE TOGGLED ===');
                console.log('New inSelectMode value:', inSelectMode);
                const currentCount = document.querySelectorAll("#userTable tbody tr").length;
                console.log('Current row count:', currentCount);

                if (inSelectMode) {
                    selectBtn.textContent = "Cancel";
                    actionContainer.style.display = "flex";
                    console.log('Entering select mode - adding checkboxes');
                    addCheckboxes();
                } else {
                    selectBtn.textContent = "Select";
                    actionContainer.style.display = "none";
                    removeCheckboxes();
                    selectedIds.clear();
                    console.log('Exiting select mode - cleared selections');
                }
                
                updateCountDisplay(currentCount);
            });

            selectAllBtn.addEventListener("click", function () {
                const checkboxes = document.querySelectorAll(".row-select");
                const allChecked = [...checkboxes].every(cb => cb.checked);
                console.log('Select All clicked. All checked?', allChecked);
                
                checkboxes.forEach(cb => {
                    cb.checked = !allChecked;
                    if (cb.checked) {
                        selectedIds.add(cb.dataset.id);
                    } else {
                        selectedIds.delete(cb.dataset.id);
                    }
                });
                
                console.log('After Select All, selectedIds:', Array.from(selectedIds));
                updateCountDisplay(document.querySelectorAll("#userTable tbody tr").length);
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

            // --- AJAX ---
            searchForm.addEventListener("submit", async function (e) {
                e.preventDefault();
                console.log('=== SEARCH SUBMITTED ===');
                console.log('inSelectMode before search:', inSelectMode);
                
                const params = new URLSearchParams(new FormData(this));
                const url = "/students/ajax?" + params.toString();
                console.log('Fetching URL:', url);
                
                try {
                    const response = await fetch(url, {
                        headers: { 
                            "X-Requested-With": "XMLHttpRequest",
                            "Accept": "application/json"
                        }
                    });

                    console.log('Response status:', response.status);
                    console.log('Response headers:', response.headers.get('content-type'));

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();
                    console.log('Search data received:', data);
                    console.log('HTML length:', data.html ? data.html.length : 0);
                    console.log('Count:', data.count);
                    
                    tableBody.innerHTML = data.html;
                    console.log('Table body updated');
                    
                    // Check select mode AFTER updating table
                    console.log('Checking if need to re-add checkboxes. inSelectMode:', inSelectMode);
                    if (inSelectMode) {
                        console.log('Re-adding checkboxes after search');
                        // Small delay to ensure DOM is updated
                        setTimeout(() => {
                            addCheckboxes();
                        }, 50);
                    }
                    
                    updateCountDisplay(data.count);
                } catch (error) {
                    console.error('=== SEARCH ERROR ===');
                    console.error('Error details:', error);
                    alert('Error fetching data: ' + error.message);
                }
            });

            resetBtn.addEventListener("click", async function () {
                console.log('=== RESET CLICKED ===');
                console.log('inSelectMode:', inSelectMode);
                
                try {
                    const response = await fetch("/students/ajax", {
                        headers: { 
                            "X-Requested-With": "XMLHttpRequest",
                            "Accept": "application/json"
                        }
                    });
                    
                    console.log('Reset response status:', response.status);

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    
                    const data = await response.json();
                    console.log('Reset data received:', data);
                    tableBody.innerHTML = data.html;
                    
                    if (inSelectMode) {
                        console.log('Re-adding checkboxes after reset');
                        setTimeout(() => {
                            addCheckboxes();
                        }, 50);
                    }
                    
                    updateCountDisplay(data.count);
                } catch (error) {
                    console.error('=== RESET ERROR ===');
                    console.error('Error details:', error);
                    alert('Error fetching data: ' + error.message);
                }
            });

            document.querySelectorAll(".sort-link").forEach(link => {
                link.addEventListener("click", async function (e) {
                    e.preventDefault();
                    console.log('=== SORT/FILTER CLICKED ===');
                    console.log('Link href:', this.href);
                    console.log('inSelectMode:', inSelectMode);
                    
                    const url = new URL(this.href);
                    const fetchUrl = "/students/ajax?" + url.searchParams.toString();
                    console.log('Fetching:', fetchUrl);
                    
                    try {
                        const response = await fetch(fetchUrl, {
                            headers: { 
                                "X-Requested-With": "XMLHttpRequest",
                                "Accept": "application/json"
                            }
                        });
                        
                        console.log('Sort response status:', response.status);

                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        
                        const data = await response.json();
                        console.log('Sort data received:', data);
                        tableBody.innerHTML = data.html;
                        
                        if (inSelectMode) {
                            console.log('Re-adding checkboxes after sort');
                            setTimeout(() => {
                                addCheckboxes();
                            }, 50);
                        }
                        
                        updateCountDisplay(data.count);
                    } catch (error) {
                        console.error('=== SORT ERROR ===');
                        console.error('Error details:', error);
                        alert('Error fetching data: ' + error.message);
                    }
                });
            });

            console.log('=== INITIAL PAGE LOAD ===');
            const initialCount = document.querySelectorAll("#userTable tbody tr").length;
            console.log('Initial row count:', initialCount);
            updateCountDisplay(initialCount);
        });
    </script>
</x-app-layout>
