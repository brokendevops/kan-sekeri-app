<?php

namespace App\Http\Controllers;

use App\Models\GlucoseReading;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GlucoseReadingController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->input('filter', '30days');
        $dateFrom = $request->input('date_from');
        $dateTo   = $request->input('date_to');

        $query = Auth::user()->glucoseReadings();

        // Tarih filtresi uygula
        switch ($filter) {
            case 'today':
                $query->whereDate('measured_at', today());
                break;
            case '7days':
                $query->where('measured_at', '>=', now()->subDays(7));
                break;
            case '30days':
                $query->where('measured_at', '>=', now()->subDays(30));
                break;
            case '90days':
                $query->where('measured_at', '>=', now()->subDays(90));
                break;
            case 'custom':
                if ($dateFrom) $query->whereDate('measured_at', '>=', $dateFrom);
                if ($dateTo)   $query->whereDate('measured_at', '<=', $dateTo);
                break;
            // 'all' -> filtre yok
        }

        $readings = (clone $query)->orderBy('measured_at', 'desc')->get();

        // İstatistikler
        $avgGlucose = $readings->avg('level');
        $maxGlucose = $readings->max('level');
        $minGlucose = $readings->min('level');
        $totalCount = $readings->count();

        // Tahmini A1C hesabı: A1C = (ortalama mg/dL + 46.7) / 28.7
        $estimatedA1c = $avgGlucose ? round(($avgGlucose + 46.7) / 28.7, 1) : null;

        // Grafik verisi (kronolojik sıra)
        $chartData = (clone $query)->orderBy('measured_at', 'asc')->get()
            ->map(fn($r) => [
                'tarih' => $r->measured_at->format('d.m H:i'),
                'deger' => $r->level,
                'tur'   => $r->type,
            ]);

        return view('dashboard', compact(
            'readings', 'chartData', 'filter',
            'dateFrom', 'dateTo',
            'avgGlucose', 'maxGlucose', 'minGlucose', 'totalCount', 'estimatedA1c'
        ));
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
            'import_file' => 'required|file|mimes:csv,txt,xls,xlsx,pdf|max:5120',
        ]);

        $file      = $request->file('import_file');
        $extension = strtolower($file->getClientOriginalExtension());
        $count     = 0;
        $skipped   = 0;

        // Türkçe ay kısaltmaları → İngilizce dönüştürme haritası
        $trMonths = [
            'Oca' => 'Jan', 'Şub' => 'Feb', 'Mar' => 'Mar', 'Nis' => 'Apr',
            'May' => 'May', 'Haz' => 'Jun', 'Tem' => 'Jul', 'Ağu' => 'Aug',
            'Eyl' => 'Sep', 'Eki' => 'Oct', 'Kas' => 'Nov', 'Ara' => 'Dec',
        ];

        if (in_array($extension, ['csv', 'txt', 'xls', 'xlsx'])) {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getRealPath());
            $worksheet   = $spreadsheet->getActiveSheet();
            $rows        = $worksheet->toArray(null, true, true, false);

            foreach ($rows as $index => $row) {
                // Boş satırları atla
                if (empty(array_filter($row))) { continue; }

                $row = array_values(array_map(fn($v) => is_string($v) ? trim($v) : (string)($v ?? ''), $row));

                // Sütun sayısı kontrolü (en az 4 sütun: tarih, saat, etiket, değer)
                if (count($row) < 4) { $skipped++; continue; }

                $tarih_raw = $row[0]; // "10 Nis 2026"
                $saat_raw  = $row[1]; // "17:57:59"
                $etiket    = $row[2]; // "Açlık,Yemekten sonra" vb.
                $level_raw = $row[3]; // "83"

                // Başlık satırını atla
                if (!is_numeric($level_raw) || $level_raw === '') { $skipped++; continue; }

                // Türkçe tarihi İngilizce'ye çevir ve parse et
                $tarih_en = str_replace(array_keys($trMonths), array_values($trMonths), $tarih_raw);
                try {
                    $measured_at = \Carbon\Carbon::createFromFormat('d M Y H:i:s', "$tarih_en $saat_raw");
                } catch (\Exception $e) {
                    try {
                        $measured_at = \Carbon\Carbon::parse("$tarih_en $saat_raw");
                    } catch (\Exception $e2) {
                        $skipped++; continue;
                    }
                }

                // Etiketlerden ölçüm türünü belirle
                $etiketLower = mb_strtolower($etiket, 'UTF-8');
                if (str_contains($etiketLower, 'açlık') || str_contains($etiketLower, 'yemekten önce')) {
                    $type = 'Açlık';
                } elseif (str_contains($etiketLower, 'yemekten sonra')) {
                    $type = 'Tokluk';
                } else {
                    // Etikette bilgi yoksa saate göre tahmin et
                    $hour = (int)$measured_at->format('H');
                    if ($hour >= 22 || $hour < 6) {
                        $type = 'Gece';
                    } elseif ($hour >= 6 && $hour < 10) {
                        $type = 'Açlık';
                    } else {
                        $type = 'Tokluk';
                    }
                }

                // Etiketleri not olarak kaydet (bilgi amaçlı)
                $notes = $etiket ?: null;

                Auth::user()->glucoseReadings()->create([
                    'measured_at' => $measured_at,
                    'level'       => (int)$level_raw,
                    'type'        => $type,
                    'notes'       => $notes,
                ]);
                $count++;
            }

        } elseif ($extension === 'pdf') {
            $parser = new \Smalot\PdfParser\Parser();
            $pdf    = $parser->parseFile($file->getRealPath());
            $text   = $pdf->getText();

            $pattern = '/(\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}:\d{2})\s+(\d+)\s+(Açlık|Tokluk|Gece)(?:\s+(.*))?/u';
            if (preg_match_all($pattern, $text, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $match) {
                    Auth::user()->glucoseReadings()->create([
                        'measured_at' => \Carbon\Carbon::parse($match[1]),
                        'level'       => (int)$match[2],
                        'type'        => $match[3],
                        'notes'       => isset($match[4]) ? trim($match[4]) : null,
                    ]);
                    $count++;
                }
            }
        }

        if ($count === 0) {
            return redirect()->route('glucose.import')
                ->with('error', "Hiç ölçüm aktarılamadı ($skipped satır atlandı). Lütfen CSV dosyanızın doğru formatta olduğunu kontrol edin.");
        }

        return redirect()->route('dashboard')->with('success', "$count adet ölçüm başarıyla içeri aktarıldı.");
    }

}
