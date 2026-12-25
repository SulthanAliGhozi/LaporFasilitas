<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

class BackendApiService
{
    protected function client(?string $token = null): PendingRequest
    {
        $baseUrl = rtrim((string) config('services.backend.url'), '/');
        $request = Http::baseUrl($baseUrl)
            ->acceptJson()
            ->timeout(15);

        $authToken = $token ?? session('api_token');
        if ($authToken) {
            $request = $request->withToken($authToken);
        }

        return $request;
    }

    public function get(string $uri, array $query = [], ?string $token = null): Response
    {
        return $this->client($token)->get($uri, $query);
    }

    public function post(string $uri, array $data = [], ?string $token = null): Response
    {
        return $this->client($token)->post($uri, $data);
    }

    public function put(string $uri, array $data = [], ?string $token = null): Response
    {
        return $this->client($token)->put($uri, $data);
    }

    public function patch(string $uri, array $data = [], ?string $token = null): Response
    {
        return $this->client($token)->patch($uri, $data);
    }

    public function postWithFile(string $uri, array $data, string $fileField, ?UploadedFile $file, ?string $token = null): Response
    {
        $request = $this->client($token);

        if ($file) {
            $request = $request->attach(
                $fileField,
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName()
            );
        }

        return $request->post($uri, $data);
    }
}
