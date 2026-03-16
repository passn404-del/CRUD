<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sample;

class SampleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sample = sample::all();
        return view('home') -> with ('sample', $sample);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $input = $request->all();
        $input['status'] = 'active'; // add this line
        Sample::create($input);
        return redirect('views')->with('Success!', 'Added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $sample = Sample::find($id);
        return view('show') ->with('Sample', $sample);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $sample = Sample::find($id);
        return view('edit' )   -> with('Sample', $sample);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $sample= Sample::find($id);
        $input = $request->all();
        $sample->update($input);
        return redirect('views')->with('flash_message','Updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        sample::destroy($id);
        return redirect('/views')->with('flash_message','Deleted');
    }
}
