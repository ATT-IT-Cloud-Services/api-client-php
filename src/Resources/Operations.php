<?php

declare(strict_types=1);

namespace Ignite\ApiClient\Resources;

/** Generated from apps/backend/app/openapi.generated.json. */
final class Operations extends ResourceClient
{
    /**
     * @generated GET /operations
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function list(?array $query = null): array
    {
        return parent::requestGet('/operations', $query);
    }

    /**
     * @generated POST /operations/[taskId]/dismiss
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function dismiss(string $taskId, ?array $body = null): array
    {
        return parent::requestPost('/operations/' . self::encode($taskId) . '/dismiss', $body);
    }
}
