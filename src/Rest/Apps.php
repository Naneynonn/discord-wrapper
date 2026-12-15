<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Builder\Apps\{ApplicationBuilder, RoleConnectionMetadataBuilder, IdentityProfileBuilder};
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Parts\{Application, ActivityInstance, ApplicationRoleConnectionMetadata, ApplicationIdentityProfile, ApplicationIdentities};

use GuzzleHttp\Promise\PromiseInterface;

final readonly class Apps extends AbstractRest
{
  public function getCurrentApplication(int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: 'applications/@me',
      ttl: $ttl,
      part: Application::class
    );
  }

  public function editCurrentApplication(ApplicationBuilder|array $params = []): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: 'applications/@me',
      options: ['json' => $params ?: new \stdClass()],
      part: Application::class
    );
  }

  public function getApplicationActivityInstance(string $application_id, string $instance_id, int $ttl = 60): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "applications/{$application_id}/activity-instances/{$instance_id}",
      ttl: $ttl,
      part: ActivityInstance::class
    );
  }

  public function getApplicationRoleConnectionMetadataRecords(string $application_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "applications/{$application_id}/role-connections/metadata",
      ttl: $ttl,
      part: ApplicationRoleConnectionMetadata::class,
      many: true
    );
  }

  public function updateApplicationRoleConnectionMetadataRecords(string $application_id, RoleConnectionMetadataBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "applications/{$application_id}/role-connections/metadata",
      options: ['json' => $params],
      part: ApplicationRoleConnectionMetadata::class,
      many: true
    );
  }

  public function updateApplicationIdentityProfile(string $application_id, string $user_id, string $provider_issued_user_id, IdentityProfileBuilder|array $params = []): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "applications/{$application_id}/users/{$user_id}/identities/{$provider_issued_user_id}/profile",
      options: ['json' => $params ?: new \stdClass()]
    );
  }

  public function getApplicationIdentityProfile(string $application_id, string $user_id, string $provider_issued_user_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "applications/{$application_id}/users/{$user_id}/identities/{$provider_issued_user_id}/profile",
      ttl: $ttl,
      part: ApplicationIdentityProfile::class
    );
  }

  public function getApplicationIdentitiesByUserId(string $application_id, string $user_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "users/{$user_id}/application-identities/{$application_id}",
      ttl: $ttl,
      part: ApplicationIdentities::class
    );
  }

  public function getApplicationIdentitiesByExternalId(string $application_id, string $provider_type, string $provider_issued_user_id, ?string $provider_id = null, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "applications/{$application_id}/application-identities/{$provider_type}/{$provider_issued_user_id}",
      options: $provider_id === null ? [] : ['query' => ['provider_id' => $provider_id]],
      ttl: $ttl,
      part: ApplicationIdentities::class
    );
  }

  public function deleteApplicationIdentity(string $user_id, string $application_id, string $provider_type, string $provider_issued_user_id, ?string $provider_id = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "users/{$user_id}/application-identities/{$application_id}/{$provider_type}/{$provider_issued_user_id}/delete",
      options: $provider_id === null ? [] : ['json' => ['provider_id' => $provider_id]]
    );
  }
}
