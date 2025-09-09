<?php

namespace App\Http\Controllers;

use App\Models\Rent_Additional;
use Illuminate\Http\Request;

class RentAdditionalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function pp()
    {
        
        return response()->json("hello", 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Rent_Additional  $rent_Additional
     * @return \Illuminate\Http\Response
     */
    public function show(Rent_Additional $rent_Additional)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Rent_Additional  $rent_Additional
     * @return \Illuminate\Http\Response
     */
    public function edit(Rent_Additional $rent_Additional)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Rent_Additional  $rent_Additional
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Rent_Additional $rent_Additional)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Rent_Additional  $rent_Additional
     * @return \Illuminate\Http\Response
     */
    public function destroy(Rent_Additional $rent_Additional)
    {
        //
    }
}
