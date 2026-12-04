<?php

declare(strict_types=1);

namespace Ignite\ApiClient\Resources;

/** Generated from apps/backend/app/openapi.generated.json. */
final class Analytics extends ResourceClient
{
    /**
     * @generated POST /analytics/collect
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function collect(?array $body = null): array
    {
        return parent::requestPost('/analytics/collect', $body);
    }

    /**
     * @generated GET /analytics/status
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function status(?array $query = null): array
    {
        return parent::requestGet('/analytics/status', $query);
    }
}
