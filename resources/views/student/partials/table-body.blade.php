@foreach ($students as $student)
    @php
        $merit = $student->merit_points;
        if ($merit > 30) {
            $status = 'Safe';
            $badgeClass = 'bg-green-100 text-green-700';
        } elseif ($merit > 20) {
            $status = 'Warning';
            $badgeClass = 'bg-yellow-100 text-yellow-800';
        } else {
            $status = 'Critical';
            $badgeClass = 'bg-red-100 text-red-700';
        }
    @endphp
    <tr>
        <th scope="row" class="text-center">{{ $student->id }}</th>
        <td class="text-center">{{ $student->name }}</td>
        <td class="text-center">{{ $student->ic }}</td>
        <td class="text-center">{{ $student->gender }}</td>
        <td class="text-center">{{ $student->kohort }}</td>
        <td class="text-center">{{ $student->class }}</td>
        <td class="text-center">
            <div class="d-flex flex-column align-items-center gap-1">
                <span class="fw-bold">{{ $student->merit_points }}</span>
                <span class="badge {{ $badgeClass }} px-2 py-1 rounded">{{ $status }}</span>
            </div>
        </td>
        <td class="text-center action-col">
            <a href="{{ route('students.show', ['id' => $student->id, 'name' => urlencode($student->name)]) }}">
                <button type="button" class="btn btn-primary" style="margin-bottom: 2px;">More</button>
            </a>
        </td>
    </tr>
@endforeach
@if ($students->isEmpty())
    <tr>
        <td colspan="8" class="text-center text-muted py-3">No students found.</td>
    </tr>
@endif
