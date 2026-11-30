<?php

namespace App\Services;

use App\Exceptions\PostApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class PostApi
{
    public function request(string $method, string $path, string $key, array $data = [], ?string $token = null): array|int
    {
        $http = Http::baseUrl(config('services.posta.url'))
            ->acceptJson()
            ->asJson()
            ->withoutRedirecting()
            ->connectTimeout(2)
            ->timeout(5);

        if ($token !== null) {
            $http->withToken($token);
        }

        try {
            $options = $method === 'GET' ? ['query' => $data] : ['json' => $data];
            $response = $http->send($method, $path, $options);
        } catch (ConnectionException) {
            throw new PostApiException(503);
        }

        if (! $response->successful()) {
            $errors = $response->status() === 422 ? $response->json('errors', []) : [];

            throw new PostApiException($response->status(), is_array($errors) ? $errors : []);
        }

        $result = $response->json($key);

        if (! is_array($result) && ! ($key === 'id' && is_int($result))) {
            throw new PostApiException(502);
        }

        return $result;
    }
}
