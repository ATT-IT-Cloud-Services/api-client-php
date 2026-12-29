<?php

declare(strict_types=1);

namespace Ignite\ApiClient\Resources;

/** Generated from apps/backend/app/openapi.generated.json. */
final class WellKnown extends ResourceClient
{
    /**
     * @generated GET /.well-known/ignite-hoster
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function ignite_hoster(?array $query = null): array
    {
        return parent::requestGet('/.well-known/ignite-hoster', $query);
    }
}
