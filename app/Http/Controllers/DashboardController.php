<?php

namespace App\Http\Controllers;

use App\Models\Emission;
use App\Models\Land;
use App\Models\LandCarbonData;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $role = $request->user()->role;

        if ($role === 'data_inputter') {
            $lands = Land::with([
                'emissions',
                'landCarbonData',
            ])->get();

            $totalEmisi = Emission::sum('total_emisi_kotor');

            $totalAktivitas = Emission::count();

            $totalPenyerapan = LandCarbonData::count();

            $totalLuas = Land::sum('luas_area');

            $perKategori = Emission::selectRaw(
                'kategori_aktivitas, COUNT(*) as jumlah, SUM(total_emisi_kotor) as total'
            )
                ->groupBy('kategori_aktivitas')
                ->get()
                ->keyBy('kategori_aktivitas');

            $totalLahan = $lands->count();

            return view('inputter.dashboard', compact(
                'role',
                'lands',
                'totalEmisi',
                'totalAktivitas',
                'totalPenyerapan',
                'totalLuas',
                'perKategori',
                'totalLahan'
            ));
        }

        return view('dashboard', ['role' => $role]);
    }
}
