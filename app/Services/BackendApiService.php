<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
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

    protected function send(callable $callback): Response
    {
        try {
            /** @var Response $response */
            $response = $callback();
        } catch (ConnectionException $e) {
            abort(502, 'Layanan backend sedang tidak aktif atau tidak dapat dihubungi.');
        }

        if ($response->serverError()) {
            abort(502, 'Layanan backend mengalami gangguan (HTTP ' . $response->status() . ').');
        }

        return $response;
    }

    public function get(string $uri, array $query = [], ?string $token = null): Response
    {
        return $this->send(fn () => $this->client($token)->get($uri, $query));
    }

    public function post(string $uri, array $data = [], ?string $token = null): Response
    {
        return $this->send(fn () => $this->client($token)->post($uri, $data));
    }

    public function put(string $uri, array $data = [], ?string $token = null): Response
    {
        return $this->send(fn () => $this->client($token)->put($uri, $data));
    }

    public function patch(string $uri, array $data = [], ?string $token = null): Response
    {
        return $this->send(fn () => $this->client($token)->patch($uri, $data));
    }

    public function delete(string $uri, array $data = [], ?string $token = null): Response
    {
        return $this->send(fn () => $this->client($token)->delete($uri, $data));
    }

    public function postWithFile(string $uri, array $data, string $fileField, ?UploadedFile $file, ?string $token = null): Response
    {
        return $this->send(function () use ($uri, $data, $fileField, $file, $token) {
            $request = $this->client($token);

            if ($file) {
                $request = $request->attach(
                    $fileField,
                    file_get_contents($file->getRealPath()),
                    $file->getClientOriginalName()
                );
            }

            return $request->post($uri, $data);
        });
    }
}
