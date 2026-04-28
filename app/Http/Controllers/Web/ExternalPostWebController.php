<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ExternalPostWebController extends Controller
{
    public function index(): View
    {
        $posts = [];
        $error = null;

        try {
            $response = Http::timeout(10)->get('https://jsonplaceholder.typicode.com/posts')->throw();
            $posts = collect($response->json())
                ->map(fn ($post) => [
                    'id' => $post['id'],
                    'title' => $post['title'],
                    'short_description' => Str::limit((string) ($post['body'] ?? ''), 50, ''),
                ])
                ->take(20)
                ->values()
                ->all();
        } catch (\Throwable $exception) {
            $error = 'Could not fetch external posts right now.';
        }

        return view('external.posts', compact('posts', 'error'));
    }
}
