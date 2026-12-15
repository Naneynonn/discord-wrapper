<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Builder\Invite\GetInviteBuilder;
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Http\Request;
use DiscordWrapper\Parts\Invite as PartsInvite;
use DiscordWrapper\Parts\InviteTargetUsersJob;

use GuzzleHttp\Promise\PromiseInterface;

final readonly class Invite extends AbstractRest
{
  public function getInvite(string $code, GetInviteBuilder|array $params = [], int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "invites/{$code}",
      options: ['query' => is_array($params) ? $params : $params->get()],
      ttl: $ttl,
      part: PartsInvite::class
    );
  }

  public function deleteInvite(string $code, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "invites/{$code}",
      options: ['headers' => Request::withAuditLogReason(reason: $reason)],
      part: PartsInvite::class
    );
  }

  public function getTargetUsers(string $code, int $ttl = 0): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "invites/{$code}/target-users",
      ttl: $ttl
    );
  }

  public function addTargetUser(string $code, string $user_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "invites/{$code}/target-users/{$user_id}"
    );
  }

  public function removeTargetUser(string $code, string $user_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "invites/{$code}/target-users/{$user_id}"
    );
  }

  public function updateTargetUsers(string $code, string $csv): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "invites/{$code}/target-users",
      options: [
        'multipart' => [
          [
            'name' => 'target_users_file',
            'contents' => $csv,
            'filename' => 'target-users.csv',
            'headers' => ['Content-Type' => 'text/csv']
          ]
        ]
      ]
    );
  }

  public function bulkAddTargetUsers(string $code, array $user_ids): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "invites/{$code}/target-users/bulk-add",
      options: ['json' => ['user_ids' => $user_ids]]
    );
  }

  public function bulkDeleteTargetUsers(string $code, array $user_ids): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "invites/{$code}/target-users/bulk-delete",
      options: ['json' => ['user_ids' => $user_ids]]
    );
  }

  public function getTargetUsersJobStatus(string $code): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "invites/{$code}/target-users/job-status",
      part: InviteTargetUsersJob::class
    );
  }
}
