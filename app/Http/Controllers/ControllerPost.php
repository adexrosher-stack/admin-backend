<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ControllerPost extends Controller
{
   
    public function index()
    {
        return response()->json(Post::all());
    }

   
    public function getByCategory($category)
    {
        if (strtolower($category) === 'all') {
            return response()->json(Post::all());
        }

        $posts = Post::whereRaw('LOWER(category) = ?', [strtolower($category)])->get();

        if ($posts->isEmpty()) {
            return response()->json(['message' => 'No posts found for this category.'], 404);
        }

        return response()->json($posts);
    }

  
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'author' => 'nullable|string',
            'category' => 'required|string',
            'description' => 'required|string',
            'image' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048', 
            'image_source' => 'nullable|string',
            'content' => 'nullable|string',
        ]);

        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $validated['image'] = $path;
        }

        $post = Post::create($validated);

       
        if (!empty($post->image)) {
            $post->image_url = asset('storage/' . $post->image);
        }

        return response()->json($post, 201);
    }

   
   public function update(Request $request, $id)
{
    $post = Post::findOrFail($id);

   
    $rules = [
        'title' => 'sometimes|string|max:255',
        'date' => 'sometimes|date',
        'author' => 'nullable|string',
        'category' => 'sometimes|string',
        'description' => 'sometimes|string',
        'image_source' => 'nullable|string',
        'content' => 'nullable|string',
    ];

  
    if ($request->hasFile('image')) {
        $rules['image'] = 'file|mimes:jpg,jpeg,png,webp|max:2048';
    }

    $validated = $request->validate($rules);

   
    if ($request->hasFile('image')) {
      
        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }

        $path = $request->file('image')->store('posts', 'public');
        $validated['image'] = $path;
    }

    $post->update($validated);

   
    if (!empty($post->image)) {
        $post->image_url = asset('storage/' . $post->image);
    }

    return response()->json($post);
}


    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        
        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return response()->json(['message' => 'Post deleted successfully']);
    }
}
