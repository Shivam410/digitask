<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ExternalPostResource;
use App\Traits\ApiResponse;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;

class ExternalController extends Controller
{
    use ApiResponse;

    public function posts(): JsonResponse
    {
        try {
            $response = Http::timeout(10)->get('https://jsonplaceholder.typicode.com/posts')->throw();

            return $this->successResponse(
                message: 'External posts fetched successfully.',
                data: ExternalPostResource::collection($response->json())
            );
        } catch (RequestException $exception) {
            return $this->errorResponse(
                message: 'Unable to fetch external posts.',
                errors: [
                    'external_api' => [$exception->getMessage()],
                ],
                status: 502
            );
        }
    }
}
