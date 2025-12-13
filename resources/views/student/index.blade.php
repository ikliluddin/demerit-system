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
            <div class="flex justify-between items-start pb-4 flex-wrap gap-4 sticky top-0 bg-white z-30 border-b border-gray-200 pb-4 pt-2">
                        <form id="searchForm" class="flex flex-wrap items-end gap-2 w-full" method="GET">
                            @csrf
                            <div class="flex items-center gap-2 w-full sm:w-auto">
                                <input 
                                    class="form-control rounded-lg w-full sm:w-72" 
                                    type="search" 
                                    name="search" 
                                    placeholder="{{ __('Search by IC, Name, Class or Kohort') }}"
                                    aria-label="Search" 
                                    value="{{ request('search') }}"> 
                                <button class="btn btn-success" type="submit">Search</button>
                                <button type="button" id="resetBtn" class="btn btn-secondary">All</button>
                            </div>

                            <div class="flex flex-wrap items-end gap-2 w-full">
                                <div>
                                    <label class="form-label mb-1 text-sm">Kohort</label>
                                    <select name="kohort" class="form-select">
                                        <option value="">All</option>
                                        @foreach($kohorts as $kohort)
                                            <option value="{{ $kohort }}" @selected(request('kohort') == $kohort)>{{ $kohort }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label mb-1 text-sm">Class</label>
                                    <select name="class" class="form-select">
                                        <option value="">All</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class }}" @selected(request('class') == $class)>{{ $class }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex items-end gap-2">
                                    <div>
                                        <label class="form-label mb-1 text-sm">Merit Min</label>
                                        <input type="number" name="merit_min" class="form-control" value="{{ request('merit_min') }}">
                                    </div>
                                    <div>
                                        <label class="form-label mb-1 text-sm">Merit Max</label>
                                        <input type="number" name="merit_max" class="form-control" value="{{ request('merit_max') }}">
                                    </div>
                                </div>
                            </div>
                        </form>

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

                    {{-- Pagination --}}
                    <div id="paginationContainer">
                        @include('student.partials.pagination', ['students' => $students])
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

    {{-- Back to top floating button --}}
    <button id="backToTop" type="button"
            class="hidden fixed bottom-6 right-6 z-50 bg-blue-600 hover:bg-blue-700 text-white rounded-full shadow-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        ↑ Top
    </button>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const selectBtn = document.getElementById("selectModeBtn");
            const searchForm = document.getElementById("searchForm");
            const resetBtn = document.getElementById("resetBtn");
            const tableBody = document.getElementById("studentTableBody");
            const countDisplay = document.getElementById("countDisplay");
            const filterKohort = searchForm.querySelector('select[name="kohort"]');
            const filterClass = searchForm.querySelector('select[name="class"]');
            const filterMeritMin = searchForm.querySelector('input[name="merit_min"]');
            const filterMeritMax = searchForm.querySelector('input[name="merit_max"]');
            let inSelectMode = false;
            let selectedIds = new Set();
            let showingSelectedOnly = false;
            let allRowsData = [];

            // Check URL parameter for auto-select mode
            const urlParams = new URLSearchParams(window.location.search);
            const autoSelectMode = urlParams.get('mode') === 'select';

            // Action buttons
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

            // Save all rows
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

            // Add checkboxes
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
                        if (this.checked) selectedIds.add(id);
                        else selectedIds.delete(id);

                        const visibleRows = document.querySelectorAll("#userTable tbody tr").length;
                        updateCountDisplay(visibleRows);
                        updateShowSelectedButton();
                    });

                    firstCell.prepend(checkbox);

                    row.style.cursor = "pointer";
                    row.addEventListener("click", function (e) {
                        if (
                            e.target.tagName === "BUTTON" ||
                            e.target.tagName === "A" ||
                            e.target.classList.contains("row-select") ||
                            e.target.closest("button") ||
                            e.target.closest("a")
                        ) return;

                        checkbox.checked = !checkbox.checked;

                        if (checkbox.checked) selectedIds.add(id);
                        else selectedIds.delete(id);

                        const visibleRows = document.querySelectorAll("#userTable tbody tr").length;
                        updateCountDisplay(visibleRows);
                        updateShowSelectedButton();
                    });
                });
            }

            function removeCheckboxes() {
                document.querySelectorAll(".row-select").forEach(c => c.remove());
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

            // Enter select mode
            function enterSelectMode() {
                inSelectMode = true;
                const count = document.querySelectorAll("#userTable tbody tr").length;
                selectBtn.textContent = "Cancel";
                actionContainer.style.display = "flex";
                saveAllRows();
                addCheckboxes();
                updateShowSelectedButton();
                updateCountDisplay(count);
            }

            // Toggle select mode
            selectBtn.addEventListener("click", function () {
                if (!inSelectMode) {
                    enterSelectMode();
                } else {
                    inSelectMode = false;
                    selectBtn.textContent = "Select";
                    actionContainer.style.display = "none";
                    removeCheckboxes();
                    selectedIds.clear();
                    showingSelectedOnly = false;
                    showSelectedBtn.textContent = "Show Selected";
                    updateCountDisplay(document.querySelectorAll("#userTable tbody tr").length);
                }
            });

            // Auto select mode
            if (autoSelectMode) {
                setTimeout(() => enterSelectMode(), 100);
            }

            // Select All
            selectAllBtn.addEventListener("click", function () {
                const checkboxes = document.querySelectorAll(".row-select");
                const allChecked = [...checkboxes].every(cb => cb.checked);

                checkboxes.forEach(cb => {
                    cb.checked = !allChecked;
                    if (cb.checked) selectedIds.add(cb.dataset.id);
                    else selectedIds.delete(cb.dataset.id);
                });

                updateCountDisplay(checkboxes.length);
                updateShowSelectedButton();
            });

            // Show Selected
            showSelectedBtn.addEventListener("click", function () {
                if (selectedIds.size === 0) return showToast('warning', "No selection.");

                const rows = document.querySelectorAll("#userTable tbody tr");

                if (!showingSelectedOnly) {
                    rows.forEach(row => {
                        const id = row.querySelector("th")?.textContent.trim();
                        if (!selectedIds.has(id)) row.style.display = "none";
                    });
                    showingSelectedOnly = true;
                    showSelectedBtn.textContent = "Show All";

                    updateCountDisplay(selectedIds.size);
                } else {
                    rows.forEach(row => row.style.display = "");
                    showingSelectedOnly = false;
                    showSelectedBtn.textContent = `Show Selected (${selectedIds.size})`;

                    updateCountDisplay(rows.length);
                }
            });

            // Assign button tak click 12/10/25 == fixed
            assignBtn.addEventListener("click", function () {
                if (selectedIds.size === 0) return showToast('warning', "No selection.");
                const ids = Array.from(selectedIds).join(",");
                window.location.href = `/assign/select?ids=${ids}`;
            });

            // Delete button (REAL FUNCTION + AJAX RELOAD)
            deleteBtn.addEventListener("click", async function () {
                if (selectedIds.size === 0) return showToast('warning', "No selection.");

                confirmAction("Are you sure you want to REMOVE selected students?", async () => {
                    const ids = Array.from(selectedIds);

                    const response = await fetch("/students/remove-multiple", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ ids })
                    });

                    const result = await response.json();

                    if (result.success) {
                        const reload = await fetch("/students/ajax", {
                            headers: {
                                "X-Requested-With": "XMLHttpRequest",
                                "Accept": "application/json"
                            }
                        });

                        const data = await reload.json();
                        tableBody.innerHTML = data.html;
                    if (typeof initConfirmHandlers === 'function') initConfirmHandlers();

                        if (inSelectMode) {
                            saveAllRows();
                            setTimeout(() => addCheckboxes(), 50);
                        }

                        selectedIds.clear();
                        updateShowSelectedButton();
                        updateCountDisplay(data.count);

                        showToast('success', "Students moved to Removed Students.");
                    } else {
                        showToast('error', "Delete failed.");
                    }
                });
            });

            const buildParams = () => {
                const params = new URLSearchParams(new FormData(searchForm));
                // Preserve page parameter from URL if exists
                const urlParams = new URLSearchParams(window.location.search);
                if (urlParams.has('page')) {
                    params.set('page', urlParams.get('page'));
                }
                return params;
            };

            const fetchAndRender = async (params) => {
                const url = "/students/ajax?" + params.toString();
                const response = await fetch(url, {
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        "Accept": "application/json"
                    }
                });
                const data = await response.json();
                tableBody.innerHTML = data.html;
                if (data.pagination) {
                    const paginationContainer = document.getElementById('paginationContainer');
                    if (paginationContainer) {
                        paginationContainer.innerHTML = data.pagination;
                        attachPaginationHandlers();
                    }
                }
                if (typeof initConfirmHandlers === 'function') initConfirmHandlers();

                if (inSelectMode) {
                    saveAllRows();
                    setTimeout(() => addCheckboxes(), 50);
                }
                showingSelectedOnly = false;
                showSelectedBtn.textContent = selectedIds.size > 0 ? `Show Selected (${selectedIds.size})` : "Show Selected";
                updateCountDisplay(data.count);
            };

            // Handle pagination clicks with AJAX
            const attachPaginationHandlers = () => {
                const paginationContainer = document.getElementById('paginationContainer');
                if (!paginationContainer) return;

                paginationContainer.querySelectorAll('.pagination a').forEach(link => {
                    // Remove existing listeners by cloning
                    const newLink = link.cloneNode(true);
                    link.parentNode.replaceChild(newLink, link);
                    
                    newLink.addEventListener('click', async function(e) {
                        e.preventDefault();
                        const url = new URL(this.href, window.location.origin);
                        const params = buildParams();
                        // Get page from pagination link
                        const page = url.searchParams.get('page');
                        if (page) {
                            params.set('page', page);
                        } else {
                            params.delete('page');
                        }
                        await fetchAndRender(params);
                        // Update URL without reload
                        const newUrl = new URL(window.location.pathname, window.location.origin);
                        params.forEach((value, key) => newUrl.searchParams.set(key, value));
                        window.history.pushState({}, '', newUrl.toString());
                    });
                });
            };

            // AJAX search + filters
            searchForm.addEventListener("submit", async function (e) {
                e.preventDefault();
                const params = buildParams();
                params.delete('page'); // Reset to page 1 on new search
                await fetchAndRender(params);
            });

            // Auto-apply on filter change (kohort/class/merit range)
            [filterKohort, filterClass, filterMeritMin, filterMeritMax].forEach(el => {
                if (!el) return;
                el.addEventListener("change", async () => {
                    const params = buildParams();
                    params.delete('page'); // Reset to page 1 on filter change
                    await fetchAndRender(params);
                });
            });

            // Reset search/filters
            resetBtn.addEventListener("click", async function () {
                searchForm.reset();
                await fetchAndRender(new URLSearchParams());
            });

            // Sorting AJAX (keep current filters)
            document.querySelectorAll(".sort-link").forEach(link => {
                link.addEventListener("click", async function (e) {
                    e.preventDefault();
                    const params = buildParams();
                    const url = new URL(this.href);
                    params.set("sort", url.searchParams.get("sort"));
                    params.delete('page'); // Reset to page 1 on sort
                    await fetchAndRender(params);
                });
            });

            // Initial load
            updateCountDisplay(document.querySelectorAll("#userTable tbody tr").length);
            attachPaginationHandlers();

            // Back to top visibility + action
            const backToTopBtn = document.getElementById('backToTop');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 200) backToTopBtn.classList.remove('hidden');
                else backToTopBtn.classList.add('hidden');
            });
            backToTopBtn.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });
    </script>

</x-app-layout>