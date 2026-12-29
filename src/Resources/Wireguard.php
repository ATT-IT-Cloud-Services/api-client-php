<?php

declare(strict_types=1);

namespace Ignite\ApiClient\Resources;

/** Generated from apps/backend/app/openapi.generated.json. */
final class Wireguard extends ResourceClient
{
    /**
     * @generated GET /wireguard/agent/[action]
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function agent(string $action, ?array $query = null): array
    {
        return parent::requestGet('/wireguard/agent/' . self::encode($action), $query);
    }

    /**
     * @generated POST /wireguard/agent/[action]
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function post_agent(string $action, ?array $body = null): array
    {
        return parent::requestPost('/wireguard/agent/' . self::encode($action), $body);
    }
}
