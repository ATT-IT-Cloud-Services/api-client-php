<?php

declare(strict_types=1);

namespace Ignite\ApiClient\Resources;

/** Generated from apps/backend/app/openapi.generated.json. */
final class Websites extends ResourceClient
{
    /**
     * @generated GET /websites
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function list(?array $query = null): array
    {
        return parent::requestGet('/websites', $query);
    }

    /**
     * @generated POST /websites
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function create(?array $body = null): array
    {
        return parent::requestPost('/websites', $body);
    }

    /**
     * @generated GET /websites/[id]
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function find(string $id, ?array $query = null): array
    {
        return parent::requestGet('/websites/' . self::encode($id), $query);
    }

    /**
     * @generated POST /websites/[id]/publish
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function publish(string $id, ?array $body = null): array
    {
        return parent::requestPost('/websites/' . self::encode($id) . '/publish', $body);
    }

    /**
     * @generated DELETE /websites/ai-credentials
     * @param array<string, scalar|null>|null $query
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function delete_ai_credentials(?array $query = null, ?array $body = null): array
    {
        return parent::requestDelete('/websites/ai-credentials', $query, $body);
    }

    /**
     * @generated GET /websites/ai-credentials
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function ai_credentials(?array $query = null): array
    {
        return parent::requestGet('/websites/ai-credentials', $query);
    }

    /**
     * @generated POST /websites/ai-credentials
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function post_ai_credentials(?array $body = null): array
    {
        return parent::requestPost('/websites/ai-credentials', $body);
    }

    /**
     * @generated GET /websites/ai-credentials/model
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function ai_credentials_model(?array $query = null): array
    {
        return parent::requestGet('/websites/ai-credentials/model', $query);
    }

    /**
     * @generated POST /websites/ai-credentials/model
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function post_ai_credentials_model(?array $body = null): array
    {
        return parent::requestPost('/websites/ai-credentials/model', $body);
    }

    /**
     * @generated DELETE /websites/ai-credentials/models
     * @param array<string, scalar|null>|null $query
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function delete_ai_credentials_models(?array $query = null, ?array $body = null): array
    {
        return parent::requestDelete('/websites/ai-credentials/models', $query, $body);
    }

    /**
     * @generated GET /websites/ai-credentials/models
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function ai_credentials_models(?array $query = null): array
    {
        return parent::requestGet('/websites/ai-credentials/models', $query);
    }

    /**
     * @generated GET /websites/ai-credentials/oauth
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function ai_credentials_oauth(?array $query = null): array
    {
        return parent::requestGet('/websites/ai-credentials/oauth', $query);
    }

    /**
     * @generated GET /websites/ai-credentials/oauth/callback
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function ai_credentials_oauth_callback(?array $query = null): array
    {
        return parent::requestGet('/websites/ai-credentials/oauth/callback', $query);
    }

    /**
     * @generated DELETE /websites/attachments
     * @param array<string, scalar|null>|null $query
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function delete_attachments(?array $query = null, ?array $body = null): array
    {
        return parent::requestDelete('/websites/attachments', $query, $body);
    }

    /**
     * @generated GET /websites/attachments
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function attachments(?array $query = null): array
    {
        return parent::requestGet('/websites/attachments', $query);
    }

    /**
     * @generated POST /websites/attachments
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function post_attachments(?array $body = null): array
    {
        return parent::requestPost('/websites/attachments', $body);
    }

    /**
     * @generated DELETE /websites/databases
     * @param array<string, scalar|null>|null $query
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function delete_databases(?array $query = null, ?array $body = null): array
    {
        return parent::requestDelete('/websites/databases', $query, $body);
    }

    /**
     * @generated GET /websites/databases
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function databases(?array $query = null): array
    {
        return parent::requestGet('/websites/databases', $query);
    }

    /**
     * @generated POST /websites/databases
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function post_databases(?array $body = null): array
    {
        return parent::requestPost('/websites/databases', $body);
    }

    /**
     * @generated GET /websites/fonts
     * @param array<string, scalar|null>|null $query
     * @return array<string, mixed>
     */
    public function fonts(?array $query = null): array
    {
        return parent::requestGet('/websites/fonts', $query);
    }
}
