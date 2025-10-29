@foreach ($students as $student)
    <tr>
        <th scope="row" class="text-center">{{ $student->id }}</th>
        <td class="text-center">{{ $student->name }}</td>
        <td class="text-center">{{ $student->ic }}</td>
        <td class="text-center">{{ $student->gender }}</td>
        <td class="text-center">{{ $student->kohort }}</td>
        <td class="text-center">{{ $student->class }}</td>
        @if ($student->merit_points > 20)
            <td class="text-center" style="color: green; font-weight: bold;">
                {{ $student->merit_points }}
            </td>
        @else
            <td class="text-center" style="color: red; font-weight: bold;">
                {{ $student->merit_points }}
            </td>
        @endif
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
