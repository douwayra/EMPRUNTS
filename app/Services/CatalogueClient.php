<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CatalogueClient
{
    private string $base;

    public function __construct()
    {
        $this->base = rtrim(config('services.catalogue.base_url'), '/');
    }

    public function getBook(int $id): ?array
    {
        $r = Http::timeout(5)->get("{$this->base}/api/books/{$id}");
        return $r->successful() ? $r->json('data') : null;
    }

    public function adjustStock(int $id, int $delta): bool
    {
        return Http::timeout(5)
            ->patch("{$this->base}/api/books/{$id}/adjust-stock", ['delta' => $delta])
            ->successful();
    }
}