<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class QuestionImageController extends Controller
{
    public function show(Question $question): Response
    {
        $image = (string) ($question->image ?? '');

        if ($image === '') {
            abort(404);
        }

        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            $response = Http::timeout(10)->get($image);

            if (! $response->successful()) {
                abort(404);
            }

            return response($response->body(), 200, [
                'Content-Type' => $response->header('Content-Type') ?: 'image/jpeg',
                'Cache-Control' => 'private, max-age=3600',
            ]);
        }

        $relative = ltrim(str_replace('storage/', '', $image), '/');
        $disk = Storage::disk('public');

        if (! $disk->exists($relative)) {
            abort(404);
        }

        return response()->file($disk->path($relative), [
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }
}
