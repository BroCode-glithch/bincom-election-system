<?php

namespace App\Http\Controllers;

use App\Models\AnnouncedPuResult;
use App\Models\Lga;
use App\Models\Party;
use App\Models\PollingUnit;
use App\Models\Ward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PollingUnitController extends Controller
{
    //
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);

        $pollingUnits = PollingUnit::orderBy('polling_unit_name', 'asc')
            ->paginate($perPage)
            ->withQueryString();

        return view('pollint-units.index', compact(
            'pollingUnits',
            'perPage'
        ));
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $perPage = $request->get('per_page', 10);

        $pollingUnit = PollingUnit::findOrFail($id);

        $results = $pollingUnit->results()
            ->paginate($perPage)
            ->withQueryString();

        return view('pollint-units.show', compact(
            'pollingUnit',
            'results',
            'perPage'
        ));
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {        
        $lgas = Lga::orderBy('lga_name', 'asc')
            ->get();

        $wards = collect();

        $parties = Party::orderBy('partyname', 'asc')
            ->get();

        // dd($parties->toArray());


        return view('pollint-units.create', compact(
            'lgas',
            'wards',
            'parties'
        ));
    }

    public function getWards($lgaId)
    {
        $wards = Ward::where('lga_id', $lgaId)
            ->orderBy('ward_name')
            ->get();

        return response()->json($wards);
    }


    public function store(Request $request)
    {
        $request->validate([
            'lga_id' => 'required',
            'ward_id' => 'required',
            'polling_unit_name' => 'required',
            'polling_unit_number' => 'required',
            'scores' => 'required|array',
        ]);

        DB::beginTransaction();

        try {

            // Generate IDs
            $nextUniqueId = (PollingUnit::max('uniqueid') ?? 0) + 1;
            $nextPollingUnitId = (PollingUnit::max('polling_unit_id') ?? 0) + 1;

            // Create Polling Unit
            $pollingUnit = PollingUnit::create([
                'uniqueid' => $nextUniqueId,
                'polling_unit_id' => $nextPollingUnitId,
                'ward_id' => $request->ward_id,
                'lga_id' => $request->lga_id,
                'uniquewardid' => $request->ward_id,
                'polling_unit_number' => $request->polling_unit_number,
                'polling_unit_name' => $request->polling_unit_name,
                'polling_unit_description' => '',
                'lat' => '',
                'long' => '',
                'entered_by_user' => 'Bincom Test',
                'date_entered' => now(),
                'user_ip_address' => $request->ip(),
            ]);

            // Save party scores
            foreach ($request->scores as $party => $score) {

                AnnouncedPuResult::create([
                    'polling_unit_uniqueid' => $pollingUnit->uniqueid,
                    'party_abbreviation' => $party,
                    'party_score' => $score,
                    'entered_by_user' => 'Bincom Test',
                    'date_entered' => now(),
                    'user_ip_address' => $request->ip(),
                ]);

            }

            DB::commit();

            return redirect()
                ->route('polling-units.index')
                ->with('success', 'Polling Unit Result Added Successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());

        }
    }


}
