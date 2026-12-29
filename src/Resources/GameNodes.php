<?php

declare(strict_types=1);

namespace Ignite\ApiClient\Resources;

/** Generated from apps/backend/app/openapi.generated.json. */
final class GameNodes extends ResourceClient
{
    /**
     * @generated GET /game-nodes
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function list(?array $query = null): array
    {
        return parent::requestGet('/game-nodes', $query);
    }

    /**
     * @generated POST /game-nodes
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function create(?array $body = null): array
    {
        return parent::requestPost('/game-nodes', $body);
    }

    /**
     * @generated DELETE /game-nodes/[id]
     * @param array<string, scalar|null>|null $query
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function remove(string $id, ?array $query = null, ?array $body = null): array
    {
        return parent::requestDelete('/game-nodes/' . self::encode($id), $query, $body);
    }

    /**
     * @generated POST /game-nodes/[id]/servers
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function servers(string $id, ?array $body = null): array
    {
        return parent::requestPost('/game-nodes/' . self::encode($id) . '/servers', $body);
    }

    /**
     * @generated DELETE /game-nodes/[id]/servers/[serverId]
     * @param array<string, scalar|null>|null $query
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function delete_servers(string $id, string $serverId, ?array $query = null, ?array $body = null): array
    {
        return parent::requestDelete('/game-nodes/' . self::encode($id) . '/servers/' . self::encode($serverId), $query, $body);
    }

    /**
     * @generated POST /game-nodes/[id]/setup
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function setup(string $id, ?array $body = null): array
    {
        return parent::requestPost('/game-nodes/' . self::encode($id) . '/setup', $body);
    }

    /**
     * @generated GET /game-nodes/agent/[action]
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function agent(string $action, ?array $query = null): array
    {
        return parent::requestGet('/game-nodes/agent/' . self::encode($action), $query);
    }

    /**
     * @generated POST /game-nodes/agent/[action]
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function post_agent(string $action, ?array $body = null): array
    {
        return parent::requestPost('/game-nodes/agent/' . self::encode($action), $body);
    }

    /**
     * @generated POST /game-nodes/password
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function password(?array $body = null): array
    {
        return parent::requestPost('/game-nodes/password', $body);
    }

    /**
     * @generated GET /game-nodes/templates
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function templates(?array $query = null): array
    {
        return parent::requestGet('/game-nodes/templates', $query);
    }
}
