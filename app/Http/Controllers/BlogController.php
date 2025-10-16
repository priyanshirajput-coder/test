<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $blogs = Blog::with(['category', 'subcategory'])->latest()->paginate(12);
    $categories = Category::whereNull('parent_id')->get();
   
    return view('admin.blogs.index', compact('blogs','categories'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::whereNull('parent_id')->get(); 
        return view('admin.blogs.create', compact('categories'));
    }

public function store(Request $request)
{
    logger('Image field exists: ' . ($request->hasFile('image') ? 'YES' : 'NO'));


    $data = $request->validate([
        'title' => 'required',
        'description' => 'required',
        'category_id' => 'required|exists:categories,id',
        'subcategory_id' => 'required|exists:categories,id',
       // 'image' => 'nullable|image',
    ]);

    
    if ($request->hasFile('image')) {
        logger('Image name: ' . $request->file('image')->getClientOriginalName());
        $data['image_path'] = $request->file('image')->store('blogs', 'public');
    } else {
        logger('No image found in request');
    }

    
    $blog = Blog::create($data);
    return response()->json([
        'success' => true,
        'message' => 'Blog created successfully!',
        'blog' => $blog,
    ]);

    return redirect()->route('blogs.index')->with('success', 'Blog created successfully.');
}




    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
{
    try {
        $blog->delete();

        return response()->json([
            'success' => true,
            'message' => 'Blog deleted successfully.',
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to delete blog.',
        ], 500);
    }
}

}
