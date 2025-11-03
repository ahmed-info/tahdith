<?php

namespace App\Http\Controllers;

use App\Models\Socialmedia;
use App\Http\Requests\StoreSocialmediaRequest;
use App\Http\Requests\UpdateSocialmediaRequest;

class SocialmediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(StoreSocialmediaRequest $request)
    {
        Socialmedia::create($request->all());
        return redirect()->route('socialmedia.edit')->with('status', 'تم اضافة روابط وسائل التواصل الاجتماعي بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(Socialmedia $socialmedia)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
         $socialmedia = Socialmedia::first();
         return $socialmedia != null ? view('socialmedia.edit', compact('socialmedia')) : view('socialmedia.create');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreSocialmediaRequest $request)
    {
        $socialmedia = Socialmedia::first();
        $socialmedia->update($request->all());
        return redirect()->route('socialmedia.edit')->with('status', 'تم تحديث روابط وسائل التواصل الاجتماعي بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Socialmedia $socialmedia)
    {
        //
    }
}
