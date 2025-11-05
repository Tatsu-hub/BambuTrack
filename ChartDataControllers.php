<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class ChartDataControllers extends Controller
{
    //DonutChart
    public function supplyData()
    {
        $url = config('services.supabase.url') . '/rest/v1/supplied_bamboo';
        $key = config('services.supabase.key');

        $response = Http::withHeaders([
            'apikey' => $key,
        ])->get($url);

        $supplies = collect($response->json());

        $grouped = $supplies
            ->filter(fn($item) => !empty($item['location']) && isset($item['quantity']))
            ->groupBy('location')
            ->map(fn($group, $location) => [
                'label' => $location,
                'value' => collect($group)->sum('quantity'),
            ])
            ->values();

        return response()->json($grouped);
    }


    // BarChart
    public function highestMonthlySupply()
{
    $url = config('services.supabase.url') . '/rest/v1/supplied_bamboo';
    $key = config('services.supabase.key');

    try {
        $response = Http::withHeaders([
            'apikey' => $key,
            'Authorization' => 'Bearer ' . $key,
        ])->timeout(30)->get($url);

        if (!$response->successful()) {
            return response()->json(['error' => 'Failed to fetch data from Supabase'], 500);
        }

        $supplies = collect($response->json());
        $targetYear = now()->year;

        $monthly = $supplies
            ->filter(fn($item) =>
                !empty($item['supplied_date']) &&
                isset($item['quantity']) &&
                \Carbon\Carbon::parse($item['supplied_date'])->year == $targetYear
            )
            ->groupBy(fn($item) =>
                \Carbon\Carbon::parse($item['supplied_date'])->format('F')
            )
            ->map(fn($group, $month) => [
                'label' => $month,
                'value' => collect($group)->sum('quantity'),
                // include all species for this month
                'all_species' => collect($group)
                    ->groupBy('species')
                    ->map(fn($speciesGroup) => [
                        'species' => $speciesGroup->first()['species'],
                        'quantity' => $speciesGroup->sum('quantity')
                    ])
                    ->values(), // keep all species in an array
                // highlight the top species for reference if needed
                'species' => collect($group)
                    ->groupBy('species')
                    ->map(fn($speciesGroup) => [
                        'species' => $speciesGroup->first()['species'],
                        'quantity' => $speciesGroup->sum('quantity')
                    ])
                    ->sortByDesc('quantity')->first(),
            ])
            ->values();

        return response()->json($monthly);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Request failed: ' . $e->getMessage()], 500);
    }
}

}
