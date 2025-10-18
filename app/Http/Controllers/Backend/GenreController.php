<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Genre;

class GenreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $listGenre = Genre::orderBy('id', 'DESC')->get();
        return view('admin.genre.index', compact('listGenre'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.genre.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $genre = new Genre();
        $genre->title = $request->title;
        $genre->slug = $request->slug;
        $genre->description = $request->description;
        $genre->status = $request->status ?? 1;
        $genre->save();
        return redirect()->route('genre.index')->with('success', 'Thêm thể loại thành công !');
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
        $genre = Genre::findOrFail($id);
        $listGenre = Genre::orderBy('id', 'DESC')->get();
        return view('admin.genre.update', compact('listGenre', 'genre'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $genre =  Genre::findOrFail($id);
        $genre->title = $request->title;
        $genre->slug = $request->slug;
        $genre->description = $request->description;
        $genre->status = $request->status ?? 1;
        $genre->save();
        return redirect()->route('genre.index')->with('success', 'Cập nhật thể loại thành công !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Genre::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Xóa thể loại thành công !');
    }
}
