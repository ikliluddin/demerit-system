<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Personal Data - {{ $student->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111; margin: 24px; }
        h1 { margin-bottom: 4px; }
        h2 { margin-top: 24px; margin-bottom: 10px; }
        .meta { font-size: 12px; color: #555; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { text-align: left; padding: 10px; border: 1px solid #ccc; font-size: 12px; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <h1>Student Personal Data</h1>
    <div class="meta">
        Generated on {{ $generatedAt->format('d/m/Y H:i') }}
    </div>

    <table>
        <tr><th>Name</th><td>{{ $student->name }}</td></tr>
        <tr><th>IC</th><td>{{ $student->ic }}</td></tr>
        <tr><th>Gender</th>
            <td>
                @if ($student->gender == 'L')
                    Male
                @elseif ($student->gender == 'P')
                    Female
                @else
                    -
                @endif
            </td>
        </tr>
        <tr><th>Kohort</th><td>{{ $student->kohort }}</td></tr>
        <tr><th>Class</th><td>{{ $student->class }}</td></tr>
        <tr><th>Merit Points</th><td>{{ $student->merit_points }}</td></tr>
    </table>

    <h2>Contribution Record</h2>
    @if(isset($contributionRecords) && $contributionRecords->count() > 0)
        <table>
            <tr>
                <th>#</th>
                <th>Contribution</th>
                <th>Merit</th>
                <th>Description</th>
                <th>Assigned By</th>
                <th>Date</th>
            </tr>
            @foreach($contributionRecords as $index => $record)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $record->contribute_type ?? ($record->contribution->contribute_type ?? '-') }}</td>
                    <td>+{{ $record->merit ?? 0 }}</td>
                    <td>{{ $record->description ?? ($record->contribution->description ?? '-') }}</td>
                    <td>{{ $record->assigned_by ?? ($record->assignedBy->name ?? '—') }}</td>
                    <td>{{ \Carbon\Carbon::parse($record->created_at)->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </table>
    @else
        <p class="meta">No contribution record found.</p>
    @endif

    <h2>Offense Record</h2>
    @if(isset($offenseRecords) && $offenseRecords->count() > 0)
        <table>
            <tr>
                <th>#</th>
                <th>Offense</th>
                <th>Demerit</th>
                <th>Description</th>
                <th>Assigned By</th>
                <th>Date</th>
            </tr>
            @foreach($offenseRecords as $index => $record)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $record->offense_type ?? ($record->offense->offense_type ?? '-') }}</td>
                    <td>-{{ $record->demerit ?? 0 }}</td>
                    <td>{{ $record->description ?? ($record->offense->description ?? '-') }}</td>
                    <td>{{ $record->assigned_by ?? ($record->assignedBy->name ?? '—') }}</td>
                    <td>{{ \Carbon\Carbon::parse($record->created_at)->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </table>
    @else
        <p class="meta">No offense record found.</p>
    @endif
</body>
</html>

