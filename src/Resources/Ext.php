<?php

declare(strict_types=1);

namespace Ignite\ApiClient\Resources;

/** Generated from apps/backend/app/openapi.generated.json. */
final class Ext extends ResourceClient
{
    /**
     * @generated DELETE /ext/[...path]
     * @param array<string, scalar|null>|null $query
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function remove(string $wildcard, ?array $query = null, ?array $body = null): array
    {
        return parent::requestDelete('/ext/' . ltrim($wildcard, '/'), $query, $body);
    }

    /**
     * @generated GET /ext/[...path]
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function find(string $wildcard, ?array $query = null): array
    {
        return parent::requestGet('/ext/' . ltrim($wildcard, '/'), $query);
    }

    /**
     * @generated PATCH /ext/[...path]
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function update(string $wildcard, ?array $body = null): array
    {
        return parent::requestPatch('/ext/' . ltrim($wildcard, '/'), $body);
    }

    /**
     * @generated POST /ext/[...path]
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function create(string $wildcard, ?array $body = null): array
    {
        return parent::requestPost('/ext/' . ltrim($wildcard, '/'), $body);
    }

    /**
     * @generated PUT /ext/[...path]
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function replace(string $wildcard, ?array $body = null): array
    {
        return parent::requestPut('/ext/' . ltrim($wildcard, '/'), $body);
    }
}
