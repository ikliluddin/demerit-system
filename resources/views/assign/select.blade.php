<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Assign Student') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h5 class="mb-3 font-semibold">Selected Students</h5>
                <table class="table table-bordered w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>IC</th>
                            <th>Class</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $index => $student)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->ic }}</td>
                            <td>{{ $student->class }}</td>
                            <td>
                                <button class="btn btn-danger btn-sm remove-btn" data-id="{{ $student->id }}">Remove</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-3 d-flex justify-content-between">
                    <a href="{{ route('students') }}" class="btn btn-secondary">Back</a>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assignModal">
                        Assign Type
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="assignModal" tabindex="-1" aria-labelledby="assignModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="assignForm" method="POST" action="{{ route('assign.confirm') }}">
                @csrf
                <input type="hidden" name="student_ids" value="{{ implode(',', $ids) }}">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="assignModalLabel">Assign Type</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Choose Type</label>
                            <select class="form-select" name="type" id="type" required>
                                <option value="" disabled selected>-- Select Type --</option>
                                <option value="contribution">Contribution</option>
                                <option value="offense">Offense</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Select Item</label>
                            <select class="form-select" name="item_id" id="item_id" required>
                                <option value="" disabled selected>-- Choose an Item --</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description (optional)</label>
                            <textarea class="form-control" name="description" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Confirm Assign</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const typeSelect = document.getElementById("type");
            const itemSelect = document.getElementById("item_id");

            typeSelect.addEventListener("change", function() {
                const type = this.value;
                itemSelect.innerHTML = '<option disabled selected>Loading...</option>';

                fetch(`/api/get-items?type=${type}`)
                    .then(res => res.json())
                    .then(data => {
                        itemSelect.innerHTML = '<option disabled selected>-- Choose an Item --</option>';
                        data.forEach(item => {
                            const option = document.createElement("option");
                            option.value = item.id;
                            option.textContent = type === "contribution" ? `${item.contribute_type} (+${item.merit})` : `${item.offense_type} (-${item.demerit})`;
                            itemSelect.appendChild(option);
                        });
                    })
                    .catch(() => {
                        itemSelect.innerHTML = '<option disabled selected>Error loading items</option>';
                    });
            });

            document.querySelectorAll(".remove-btn").forEach(btn => {
                btn.addEventListener("click", function() {
                    this.closest("tr").remove();
                });
            });
        });
    </script>
</x-app-layout>
