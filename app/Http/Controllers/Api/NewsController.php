<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => News::all()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'author' => 'required|string|max:100'
        ]);

        $news = News::create($validated);
        
        return response()->json([
            'success' => true,
            'data' => $news
        ], 201);
    }

    public function show(News $news)
    {
        return response()->json([
            'success' => true,
            'data' => $news
        ]);
    }

    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'author' => 'sometimes|string|max:100'
        ]);

        $news->update($validated);
        
        return response()->json([
            'success' => true,
            'data' => $news
        ]);
    }

    public function destroy(News $news)
    {
        $news->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil dihapus'
        ]);
    }
}