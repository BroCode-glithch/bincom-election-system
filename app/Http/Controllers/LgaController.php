<?php

namespace App\Http\Controllers;

use App\Models\Lga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LgaController extends Controller
{
    public function index(Request $request) {
        
        $lgas = Lga::orderBy('lga_name', 'asc')->get();

        $results = collect();

        if ($request->filled('lga')) {
            $results = DB::table('announced_pu_results')
                ->join('polling_unit', 'announced_pu_results.polling_unit_uniqueid', '=', 'polling_unit.uniqueid')
                ->where('polling_unit.lga_id', $request->input('lga'))
                ->select('party_abbreviation', DB::raw('SUM(party_score) as total_score'))
                ->groupBy('party_abbreviation')
                ->orderBy('party_abbreviation')
                ->get();
        }

        $selectedLga = null;

        if ($request->filled('lga')) {
            $selectedLga = $lgas->firstWhere('lga_id', $request->lga);
        }
                

        return view('lgas.results', compact('lgas', 'results', 'selectedLga'));
    }
}
