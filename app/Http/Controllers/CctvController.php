<?php

namespace App\Http\Controllers;

class CctvController extends Controller
{
    public function index()
    {
        return view('dashboard', ['posts' => $this->readings(), 'simulasi' => config('cctv.simulasi')]);
    }

    public function status()
    {
        return response()->json(['waktu' => now()->toIso8601String(), 'posts' => $this->readings()]);
    }

    private function readings(): array
    {
        return collect(config('cctv.posts'))->map(function ($p, $i) {
            // SIMULASI: ganti baris ini dengan pembacaan sensor / database.
            $tinggi = config('cctv.simulasi')
                ? (int) round($p['max'] * (0.4 + 0.3 * sin(time() / 90 + $i * 1.7)))
                : null;

            $status = match (true) {
                $tinggi === null => 'Tidak ada data',
                $tinggi >= $p['siaga1'] => 'Siaga 1',
                $tinggi >= $p['siaga2'] => 'Siaga 2',
                $tinggi >= $p['siaga3'] => 'Siaga 3',
                default => 'Normal',
            };

            return $p + compact('tinggi', 'status');
        })->all();
    }
}
