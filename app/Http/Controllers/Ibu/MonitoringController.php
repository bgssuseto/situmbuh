<?php

namespace App\Http\Controllers\Ibu;

use App\Http\Controllers\Controller;
use App\Models\Child;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MonitoringController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Retrieve children belonging to logged in mother
        $mother = $user ? $user->mother : null;

        if (!$mother) {
            // Fallback sample child for display/testing
            $child = Child::with([
                'mother.puskesmas',
                'birthRecord',
                'growthMeasurements' => fn($q) => $q->orderBy('age_month', 'asc'),
                'latestPrediction',
                'monitoringNotes'
            ])->first();
        } else {
            $child = Child::with([
                'mother.puskesmas',
                'birthRecord',
                'growthMeasurements' => fn($q) => $q->orderBy('age_month', 'asc'),
                'latestPrediction',
                'monitoringNotes'
            ])->where('mother_id', $mother->id)->first() ?? Child::with([
                'mother.puskesmas',
                'birthRecord',
                'growthMeasurements' => fn($q) => $q->orderBy('age_month', 'asc'),
                'latestPrediction',
                'monitoringNotes'
            ])->first();
        }

        return response()->json([
            'success' => true,
            'child' => $child,
        ]);
    }
}
