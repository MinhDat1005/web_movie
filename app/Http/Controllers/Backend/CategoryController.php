<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $listcat = Category::orderBy('id', 'DESC')->get();
        return view('admin.category.index', compact('listcat'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $category = new Category();
        $category->title = $request->title;
        $category->slug = $request->slug;
        $category->description = $request->description;
        $category->status = $request->status ?? 0;
        $category->save();
        return redirect()->route('category.index')->with('success', 'Thêm danh mục thành công !');

        // $data = $request->all();
        // $category->title = $data['title'];
        // $category->description = $data['description'];
        // $category->status = $data['status'] ?? 0;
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
        $category = Category::findOrFail($id);
        $listcat = Category::all();
        return view('admin.category.update', compact('listcat', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $category =  Category::findOrFail($id);
        $category->title = $request->title;
        $category->slug = $request->slug;
        $category->description = $request->description;
        $category->status = $request->status ?? 0;
        $category->save();
        return redirect()->route('category.index')->with('success', 'Cập nhật danh mục thành công !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Category::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Xóa danh mục thành công !');
    }
}
