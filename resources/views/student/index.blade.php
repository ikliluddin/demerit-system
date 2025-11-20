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

    <!-- Assign Modal -->
    {{-- <div class="modal fade" id="assignModal" tabindex="-1" aria-labelledby="assignModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="assignForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title" id="assignModalLabel">Assign To Students</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <div class="mb-3">
                    <label for="assignType" class="form-label">Type</label>
                    <select id="assignType" class="form-select" required>
                    <option value="">-- Choose Type --</option>
                    <option value="contribution">Contribution</option>
                    <option value="offense">Offense</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="assignItem" class="form-label">Select Item</label>
                    <select id="assignItem" class="form-select" required>
                    <option value="">-- Select Item --</option>
                    </select>
                </div>
                </div>
                <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Confirm</button>
                </div>
            </div>
            </form>
        </div>
    </div> --}}

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const selectBtn = document.getElementById("selectModeBtn");
            const searchForm = document.getElementById("searchForm");
            const resetBtn = document.getElementById("resetBtn");
            const tableBody = document.getElementById("studentTableBody");
            const countDisplay = document.getElementById("countDisplay");
            let inSelectMode = false;
            let selectedIds = new Set();
            let showingSelectedOnly = false;
            let allRowsData = [];

            // Check URL parameter for auto-select mode
            const urlParams = new URLSearchParams(window.location.search);
            const autoSelectMode = urlParams.get('mode') === 'select';

            // Action buttons container
            const actionContainer = document.createElement("div");
            actionContainer.classList.add("flex", "gap-2", "items-center", "mt-3");
            actionContainer.style.display = "none";

            const selectAllBtn = document.createElement("button");
            selectAllBtn.className = "btn btn-secondary";
            selectAllBtn.textContent = "Select All";

            const showSelectedBtn = document.createElement("button");
            showSelectedBtn.className = "btn btn-info";
            showSelectedBtn.textContent = "Show Selected";

            const assignBtn = document.createElement("button");
            assignBtn.className = "btn btn-warning";
            assignBtn.textContent = "Assign";

            const deleteBtn = document.createElement("button");
            deleteBtn.className = "btn btn-danger";
            deleteBtn.textContent = "Remove";

            actionContainer.append(selectAllBtn, showSelectedBtn, assignBtn, deleteBtn);

            const buttonGroup = selectBtn.closest("div.flex.gap-2.items-center");
            buttonGroup.parentNode.insertBefore(actionContainer, buttonGroup.nextSibling);

            // Save all rows to memory
            function saveAllRows() {
                const rows = document.querySelectorAll("#userTable tbody tr");
                allRowsData = Array.from(rows).map(row => ({
                    id: row.querySelector("th")?.textContent.trim(),
                    html: row.outerHTML
                }));
            }

            function updateCountDisplay(count) {
                if (inSelectMode) {
                    countDisplay.textContent = `${count} Result Shown - ${selectedIds.size} Selected`;
                } else {
                    countDisplay.textContent = `${count} Result Shown`;
                }
            }

            function addCheckboxes() {
                const rows = document.querySelectorAll("#userTable tbody tr");
                
                rows.forEach(row => {
                    const firstCell = row.querySelector("th");
                    if (!firstCell) return;
                    
                    const id = firstCell.textContent.trim();
                    
                    if (firstCell.querySelector(".row-select")) return;
                    
                    const checkbox = document.createElement("input");
                    checkbox.type = "checkbox";
                    checkbox.classList.add("row-select");
                    checkbox.dataset.id = id;
                    
                    if (selectedIds.has(id)) {
                        checkbox.checked = true;
                    }
                    
                    checkbox.addEventListener("change", function () {
                        if (this.checked) {
                            selectedIds.add(this.dataset.id);
                        } else {
                            selectedIds.delete(this.dataset.id);
                        }
                        const visibleRows = document.querySelectorAll("#userTable tbody tr").length;
                        updateCountDisplay(visibleRows);
                        updateShowSelectedButton();
                    });
                    
                    firstCell.prepend(checkbox);
                    
                    row.style.cursor = "pointer";
                    row.addEventListener("click", function(e) {
                        if (e.target.tagName === "BUTTON" || 
                            e.target.tagName === "A" || 
                            e.target.classList.contains("row-select") ||
                            e.target.closest("button") ||
                            e.target.closest("a")) {
                            return;
                        }
                        
                        checkbox.checked = !checkbox.checked;
                        
                        if (checkbox.checked) {
                            selectedIds.add(checkbox.dataset.id);
                        } else {
                            selectedIds.delete(checkbox.dataset.id);
                        }
                        
                        const visibleRows = document.querySelectorAll("#userTable tbody tr").length;
                        updateCountDisplay(visibleRows);
                        updateShowSelectedButton();
                    });
                    
                    row.addEventListener("mouseenter", function() {
                        if (inSelectMode) {
                            this.style.backgroundColor = "#f0f8ff";
                        }
                    });
                    
                    row.addEventListener("mouseleave", function() {
                        this.style.backgroundColor = "";
                    });
                });
            }

            function removeCheckboxes() {
                const checkboxes = document.querySelectorAll(".row-select");
                checkboxes.forEach(c => c.remove());
            }

            function updateShowSelectedButton() {
                if (selectedIds.size > 0) {
                    showSelectedBtn.textContent = `Show Selected (${selectedIds.size})`;
                    showSelectedBtn.disabled = false;
                } else {
                    showSelectedBtn.textContent = "Show Selected";
                    showSelectedBtn.disabled = true;
                }
            }

            function enterSelectMode() {
                inSelectMode = true;
                const currentCount = document.querySelectorAll("#userTable tbody tr").length;
                selectBtn.textContent = "Cancel";
                actionContainer.style.display = "flex";
                saveAllRows();
                addCheckboxes();
                updateShowSelectedButton();
                updateCountDisplay(currentCount);
            }

            // Toggle select mode
            selectBtn.addEventListener("click", function () {
                if (!inSelectMode) {
                    enterSelectMode();
                } else {
                    // Exit select mode
                    inSelectMode = false;
                    const currentCount = document.querySelectorAll("#userTable tbody tr").length;
                    selectBtn.textContent = "Select";
                    actionContainer.style.display = "none";
                    removeCheckboxes();
                    selectedIds.clear();
                    showingSelectedOnly = false;
                    showSelectedBtn.textContent = "Show Selected";
                    showSelectedBtn.classList.remove("btn-warning");
                    showSelectedBtn.classList.add("btn-info");
                    updateCountDisplay(currentCount);
                }
            });

            // 🔥 Auto-trigger select mode if URL parameter exists
            if (autoSelectMode) {
                setTimeout(() => {
                    enterSelectMode();
                }, 100);
            }

            // ... rest of the code (Select All, Show Selected, etc.) tetap sama macam sebelum ni
            
            // Select All button
            selectAllBtn.addEventListener("click", function () {
                const checkboxes = document.querySelectorAll(".row-select");
                const allChecked = [...checkboxes].every(cb => cb.checked);
                
                checkboxes.forEach(cb => {
                    cb.checked = !allChecked;
                    if (cb.checked) {
                        selectedIds.add(cb.dataset.id);
                    } else {
                        selectedIds.delete(cb.dataset.id);
                    }
                });
                
                const visibleRows = document.querySelectorAll("#userTable tbody tr").length;
                updateCountDisplay(visibleRows);
                updateShowSelectedButton();
            });

            // Show Selected button
            showSelectedBtn.addEventListener("click", function () {
                if (selectedIds.size === 0) {
                    alert("Please select at least one student first.");
                    return;
                }

                if (!showingSelectedOnly) {
                    const rows = document.querySelectorAll("#userTable tbody tr");
                    rows.forEach(row => {
                        const id = row.querySelector("th")?.textContent.trim();
                        if (!selectedIds.has(id)) {
                            row.style.display = "none";
                        }
                    });
                    showingSelectedOnly = true;
                    showSelectedBtn.textContent = "Show All";
                    showSelectedBtn.classList.remove("btn-info");
                    showSelectedBtn.classList.add("btn-warning");
                    
                    updateCountDisplay(selectedIds.size);
                } else {
                    const rows = document.querySelectorAll("#userTable tbody tr");
                    rows.forEach(row => {
                        row.style.display = "";
                    });
                    showingSelectedOnly = false;
                    showSelectedBtn.textContent = `Show Selected (${selectedIds.size})`;
                    showSelectedBtn.classList.remove("btn-warning");
                    showSelectedBtn.classList.add("btn-info");
                    
                    updateCountDisplay(document.querySelectorAll("#userTable tbody tr").length);
                }
            });

            assignBtn.addEventListener("click", function () {
                if (selectedIds.size === 0) return alert("Please select at least one student.");

                const ids = Array.from(selectedIds).join(",");
                window.location.href = `/assign/select?ids=${ids}`;
            });

            deleteBtn.addEventListener("click", function () {
                if (selectedIds.size === 0) return alert("Please select at least one student.");
                if (confirm("Are you sure you want to delete selected students?")) {
                    alert("Delete clicked for IDs: " + Array.from(selectedIds).join(", "));
                }
            });

            // AJAX Search
            searchForm.addEventListener("submit", async function (e) {
                e.preventDefault();
                
                const params = new URLSearchParams(new FormData(this));
                const url = "/students/ajax?" + params.toString();
                
                try {
                    const response = await fetch(url, {
                        headers: { 
                            "X-Requested-With": "XMLHttpRequest",
                            "Accept": "application/json"
                        }
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();
                    tableBody.innerHTML = data.html;
                    showingSelectedOnly = false;
                    
                    if (inSelectMode) {
                        saveAllRows();
                        setTimeout(() => {
                            addCheckboxes();
                            updateShowSelectedButton();
                        }, 50);
                    }
                    
                    updateCountDisplay(data.count);
                } catch (error) {
                    console.error('Search error:', error);
                    alert('Error fetching data: ' + error.message);
                }
            });

            // Reset Button
            resetBtn.addEventListener("click", async function () {
                try {
                    const response = await fetch("/students/ajax", {
                        headers: { 
                            "X-Requested-With": "XMLHttpRequest",
                            "Accept": "application/json"
                        }
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    
                    const data = await response.json();
                    tableBody.innerHTML = data.html;
                    showingSelectedOnly = false;
                    
                    if (inSelectMode) {
                        saveAllRows();
                        setTimeout(() => {
                            addCheckboxes();
                            updateShowSelectedButton();
                        }, 50);
                    }
                    
                    updateCountDisplay(data.count);
                } catch (error) {
                    console.error('Reset error:', error);
                    alert('Error fetching data: ' + error.message);
                }
            });

            // filter pakai ajax
            document.querySelectorAll(".sort-link").forEach(link => {
                link.addEventListener("click", async function (e) {
                    e.preventDefault();
                    
                    const url = new URL(this.href);
                    const fetchUrl = "/students/ajax?" + url.searchParams.toString();
                    
                    try {
                        const response = await fetch(fetchUrl, {
                            headers: { 
                                "X-Requested-With": "XMLHttpRequest",
                                "Accept": "application/json"
                            }
                        });

                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        
                        const data = await response.json();
                        tableBody.innerHTML = data.html;
                        showingSelectedOnly = false;
                        
                        if (inSelectMode) {
                            saveAllRows();
                            setTimeout(() => {
                                addCheckboxes();
                                updateShowSelectedButton();
                            }, 50);
                        }
                        
                        updateCountDisplay(data.count);
                    } catch (error) {
                        console.error('Sort error:', error);
                        alert('Error fetching data: ' + error.message);
                    }
                });
            });

            // Initial setup
            const initialCount = document.querySelectorAll("#userTable tbody tr").length;
            updateCountDisplay(initialCount);
            updateShowSelectedButton();
        });
    </script>
</x-app-layout>