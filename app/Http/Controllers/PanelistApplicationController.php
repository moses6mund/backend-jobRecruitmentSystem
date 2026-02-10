<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\PanelistApplication;

class PanelistApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    public function index()
    {
        $panelists = User::where('roles', 'panelist')->get();
        return response()->json([
            'panelists' => $panelists
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(PanelistApplication $panelistApplication)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PanelistApplication $panelistApplication)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PanelistApplication $panelistApplication)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PanelistApplication $panelistApplication)
    {
        //
    }
}
