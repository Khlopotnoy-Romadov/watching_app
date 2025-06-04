<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Media;

class MediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // return response()->json([
        //     ['id' => 1, 'title' => 'Мстители', 'type' => 'movie', 'rating' => '1', 'status' => 'planned'],
        //     ['id' => 2, 'title' => 'Ходячие мертвецы', 'type' => 'series', 'rating' => '5', 'status' => 'watching'],
        //     ['id' => 3, 'title' => 'Наруто', 'type' => 'anime', 'rating' => '10', 'status' => 'completed']
        // ]);
        // Следующую строку добавить после доработки модели Media
        // return response()->json(Media::all()); 
        return response()->json(Media::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
        {
            $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:movie,series,anime',
            'status' => 'required|in:planned,watching,completed,dropped',
            'rating' => 'nullable|integer|between:0,10',
            'notes' => 'nullable|string',
            'poster_url' => 'nullable|url',
            'episodes_watched' => 'nullable|integer',
            'total_episodes' => 'nullable|integer'
        ]);

        return Media::create($validated + ['user_id' => auth()->id()]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Media $media)
    {
        \Log::debug('Request data:', $request->all()); // Логируем входящие данные

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'type' => 'sometimes|in:movie,series,anime',
            'status' => 'sometimes|in:planned,watching,completed,dropped',
            'rating' => 'sometimes|integer|between:0,10',
            'notes' => 'sometimes|string',
            'poster_url' => 'sometimes|url',
            'episodes_watched' => 'sometimes|integer',
            'total_episodes' => 'sometimes|integer'
        ]);

        \Log::debug('Validated data:', $validated); // Логируем после валидации

        try {
            $media->update($validated);
            return response()->json($media);
        } catch (\Exception $e) {
            \Log::error('Update error:', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Server error'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Media $media)
    {

        $media->delete();

        return response()->json(['message' => 'Медиа успешно удалено']);
    }
}
