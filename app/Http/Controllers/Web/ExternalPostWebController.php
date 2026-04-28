<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ExternalPostWebController extends Controller
{
    public function index(Request $request): View
    {
        $posts = null;
        $error = null;

        try {
            $response = Http::timeout(10)->get('https://jsonplaceholder.typicode.com/posts')->throw();
            $collection = collect($response->json())
                ->map(fn ($post) => [
                    'id' => $post['id'],
                    'title' => $post['title'],
                    'short_description' => Str::limit((string) ($post['body'] ?? ''), 50, ''),
                ]);

            $perPage = 10;
            $currentPage = Paginator::resolveCurrentPage() ?: 1;
            $currentItems = $collection->forPage($currentPage, $perPage)->values();

            $posts = new LengthAwarePaginator(
                $currentItems,
                $collection->count(),
                $perPage,
                $currentPage,
                [
                    'path' => $request->url(),
                    'query' => $request->query(),
                ]
            );
        } catch (\Throwable $exception) {
            $error = 'Could not fetch external posts right now.';
        }

        return view('external.posts', compact('posts', 'error'));
    }
}
