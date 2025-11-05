<?php

namespace App\Http\Controllers;

use App\Models\ContributionRecord;
use App\Models\OffenseRecord;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    public function deleteContribution($id)
    {
        $record = ContributionRecord::findOrFail($id);
        $record->delete();

        return back()->with('success', 'Contribution record deleted successfully.');
    }

    public function deleteOffense($id)
    {
        $record = OffenseRecord::findOrFail($id);
        $record->delete();

        return back()->with('success', 'Offense record deleted successfully.');
    }
}
