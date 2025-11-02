<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Offense;
use App\Models\Contribution;

Route::get('api/get-items', function (Request $request) {
    $type = $request->query('type');
    if ($type === 'offense') {
        return response()->json(Offense::all());
    } elseif ($type === 'contribution') {
        return response()->json(Contribution::all());
    }
    return response()->json([]);
});
