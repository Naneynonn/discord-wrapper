<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Builder\Entitlement\{ListEntitlementsBuilder, CreateTestEntitlementBuilder};
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Parts\Entitlement as PartsEntitlement;

use GuzzleHttp\Promise\PromiseInterface;

final readonly class Entitlement extends AbstractRest
{
  public function listEntitlements(string $application_id, ListEntitlementsBuilder|array $params = [], int $ttl = 0): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "applications/{$application_id}/entitlements",
      options: ['query' => is_array($params) ? $params : $params->get()],
      ttl: $ttl,
      part: PartsEntitlement::class,
      many: true
    );
  }

  public function getEntitlement(string $application_id, string $entitlement_id, int $ttl = 0): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "applications/{$application_id}/entitlements/{$entitlement_id}",
      ttl: $ttl,
      part: PartsEntitlement::class
    );
  }

  public function consumeEntitlement(string $application_id, string $entitlement_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "applications/{$application_id}/entitlements/{$entitlement_id}/consume"
    );
  }

  public function createTestEntitlement(string $application_id, CreateTestEntitlementBuilder|array $params): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "applications/{$application_id}/entitlements",
      options: ['json' => is_array($params) ? $params : $params->get()],
      part: PartsEntitlement::class
    );
  }

  public function deleteTestEntitlement(string $application_id, string $entitlement_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "applications/{$application_id}/entitlements/{$entitlement_id}"
    );
  }
}
