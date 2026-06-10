<?php

namespace App\Http\Controllers;

use App\Models\category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = category::all();

        return view('category.index', [
            'categories' => $categories,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        dd($request->all());

        $request->validate([
            'name' => 'required',
        ]);
        $category = new category();
        $category->name = $request->name;
        $category->active = $request->active == 'on' ? true : false;
        $category->save();

        return redirect()
            ->route('categories.index')
            ->with('succes', 'category berhasil di tambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(category $category)
    {
        return view('category.edit', [
            'category' => $category,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, category $category)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $category->name = $request->name;
        $category->active = $request->active == 'on';
        $category->save();

        return redirect()
            ->route('categories.index')
            ->with('succes', 'category berhasil di perbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(category $category)
    {
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('succes', 'cetegory berhasil di hapus!');
    }
}
