<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $listCountry = Country::orderBy('id', 'DESC')->get();
        return view('admin.country.index', compact('listCountry'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.country.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $country = new Country();
        $country->title = $request->title;
        $country->slug = $request->slug;
        $country->description = $request->description;
        $country->status = $request->status ?? 1;
        $country->save();
        return redirect()->route('country.index')->with('success', 'Thêm Quốc gia thành công !');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $country = Country::findOrFail($id);
        $listCountry = Country::orderBy('id', 'DESC')->get();
        return view('admin.country.update', compact('listCountry', 'country'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $country =  Country::findOrFail($id);
        $country->title = $request->title;
        $country->slug = $request->slug;
        $country->description = $request->description;
        $country->status = $request->status ?? 1;
        $country->save();
        return redirect()->route('country.index')->with('success', 'Cập nhật Quốc gia thành công !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Country::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Xóa Quốc gia thành công !');
    }
}
