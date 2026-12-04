<?php

declare(strict_types=1);

namespace Ignite\ApiClient\Resources;

/** Generated from apps/backend/app/openapi.generated.json. */
final class Sepa extends ResourceClient
{
    /**
     * @generated GET /sepa/config
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function config(?array $query = null): array
    {
        return parent::requestGet('/sepa/config', $query);
    }

    /**
     * @generated GET /sepa/mandates
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function mandates(?array $query = null): array
    {
        return parent::requestGet('/sepa/mandates', $query);
    }

    /**
     * @generated POST /sepa/mandates
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function post_mandates(?array $body = null): array
    {
        return parent::requestPost('/sepa/mandates', $body);
    }

    /**
     * @generated GET /sepa/mandates/[id]
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function get_mandates(string $id, ?array $query = null): array
    {
        return parent::requestGet('/sepa/mandates/' . self::encode($id), $query);
    }

    /**
     * @generated POST /sepa/mandates/[id]/revoke
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function mandates_revoke(string $id, ?array $body = null): array
    {
        return parent::requestPost('/sepa/mandates/' . self::encode($id) . '/revoke', $body);
    }

    /**
     * @generated POST /sepa/mandates/preview
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function mandates_preview(?array $body = null): array
    {
        return parent::requestPost('/sepa/mandates/preview', $body);
    }

    /**
     * @generated POST /sepa/mandates/vop
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function mandates_vop(?array $body = null): array
    {
        return parent::requestPost('/sepa/mandates/vop', $body);
    }
}
