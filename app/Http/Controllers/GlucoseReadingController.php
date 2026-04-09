<?php

namespace App\Http\Controllers;

use App\Models\GlucoseReading;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GlucoseReadingController extends Controller
{
    public function index()
    {
        $readings = Auth::user()->glucoseReadings()->orderBy('measured_at', 'desc')->get();
        
        $chartData = Auth::user()->glucoseReadings()
            ->orderBy('measured_at', 'asc')
            ->get()
            ->map(function ($reading) {
                return [
                    'tarih' => $reading->measured_at->format('Y-m-d H:i'),
                    'deger' => $reading->level,
                    'tur' => $reading->type
                ];
            });

        return view('dashboard', compact('readings', 'chartData'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'level' => 'required|numeric|min:20|max:1000',
            'type' => 'required|in:Açlık,Tokluk,Gece',
            'measured_at' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
        ]);

        $validated['measured_at'] = $validated['measured_at'] ?? now();

        Auth::user()->glucoseReadings()->create($validated);

        return redirect()->route('dashboard')->with('success', 'Ölçüm başarıyla eklendi.');
    }

    public function destroy(GlucoseReading $glucoseReading)
    {
        if ($glucoseReading->user_id === Auth::id()) {
            $glucoseReading->delete();
        }

        return redirect()->route('dashboard')->with('success', 'Ölçüm silindi.');
    }

    public function importView()
    {
        return view('import');
    }

    public function processImport(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|max:5120',
        ]);

        $file = $request->file('csv_file');
        $csvData = file_get_contents($file->getRealPath());
        $rows = array_map('str_getcsv', explode("\n", trim($csvData)));
        
        $count = 0;
        foreach ($rows as $row) {
            if (empty($row) || count($row) < 3) continue;

            $row = array_map('trim', $row);

            $measured_at = $row[0];
            $level = $row[1];
            $type = $row[2];
            $notes = $row[3] ?? null;

            if (is_numeric($level) && in_array($type, ['Açlık', 'Tokluk', 'Gece']) && strtotime($measured_at) !== false) {
                Auth::user()->glucoseReadings()->create([
                    'measured_at' => \Carbon\Carbon::parse($measured_at),
                    'level' => (int)$level,
                    'type' => $type,
                    'notes' => $notes ?: null,
                ]);
                $count++;
            }
        }

        return redirect()->route('dashboard')->with('success', "$count adet ölçüm başarıyla içeri aktarıldı.");
    }
}
