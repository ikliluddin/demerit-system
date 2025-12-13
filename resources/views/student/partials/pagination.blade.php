@if ($students->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $students->links('pagination::bootstrap-4') }}
    </div>
@endif

