<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Builder\Webhook\{WebhookBuilder, WebhookMessageBuilder, WebhookMessageQueryBuilder};
use DiscordWrapper\Http\Request;
use DiscordWrapper\Parts\{Webhook as PartsWebhook, Message};

use GuzzleHttp\Promise\PromiseInterface;

final readonly class Webhook extends AbstractRest
{
  public function createWebhook(string $channel_id, WebhookBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "channels/{$channel_id}/webhooks",
      options: [
        'json' => $params,
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: PartsWebhook::class
    );
  }

  public function getChannelWebhooks(string $channel_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "channels/{$channel_id}/webhooks",
      ttl: $ttl,
      part: PartsWebhook::class,
      many: true
    );
  }

  public function getGuildWebhooks(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/webhooks",
      ttl: $ttl,
      part: PartsWebhook::class,
      many: true
    );
  }

  public function getWebhook(string $webhook_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "webhooks/{$webhook_id}",
      ttl: $ttl,
      part: PartsWebhook::class
    );
  }

  public function getWebhookWithToken(string $webhook_id, string $webhook_token, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "webhooks/{$webhook_id}/{$webhook_token}",
      options: ['auth' => false],
      ttl: $ttl,
      part: PartsWebhook::class
    );
  }

  public function modifyWebhook(string $webhook_id, WebhookBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->getForModify();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "webhooks/{$webhook_id}",
      options: [
        'json' => $params ?: new \stdClass(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: PartsWebhook::class
    );
  }

  public function modifyWebhookWithToken(string $webhook_id, string $webhook_token, WebhookBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->getForToken();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "webhooks/{$webhook_id}/{$webhook_token}",
      options: [
        'auth' => false,
        'json' => $params ?: new \stdClass(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: PartsWebhook::class
    );
  }

  public function deleteWebhook(string $webhook_id, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "webhooks/{$webhook_id}",
      options: ['headers' => Request::withAuditLogReason(reason: $reason)]
    );
  }

  public function deleteWebhookWithToken(string $webhook_id, string $webhook_token, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "webhooks/{$webhook_id}/{$webhook_token}",
      options: [
        'auth' => false,
        'headers' => Request::withAuditLogReason(reason: $reason)
      ]
    );
  }

  public function executeWebhook(string $webhook_id, string $webhook_token, WebhookMessageBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->getOptions();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "webhooks/{$webhook_id}/{$webhook_token}",
      options: ['auth' => false] + $params,
      part: Message::class,
      allowEmpty: true
    );
  }

  public function executeSlackCompatibleWebhook(string $webhook_id, string $webhook_token, array $params): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "webhooks/{$webhook_id}/{$webhook_token}/slack",
      options: ['auth' => false] + $params,
      part: Message::class,
      allowEmpty: true
    );
  }

  public function executeGitHubCompatibleWebhook(string $webhook_id, string $webhook_token, array $params): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "webhooks/{$webhook_id}/{$webhook_token}/github",
      options: ['auth' => false] + $params,
      part: Message::class,
      allowEmpty: true
    );
  }

  public function getWebhookMessage(string $webhook_id, string $webhook_token, string $message_id, WebhookMessageQueryBuilder|array $params = [], int $ttl = 0): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "webhooks/{$webhook_id}/{$webhook_token}/messages/{$message_id}",
      options: [
        'auth' => false,
        'query' => $params
      ],
      ttl: $ttl,
      part: Message::class
    );
  }

  public function editWebhookMessage(string $webhook_id, string $webhook_token, string $message_id, WebhookMessageBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->getOptions(edit: true);

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "webhooks/{$webhook_id}/{$webhook_token}/messages/{$message_id}",
      options: ['auth' => false] + $params,
      part: Message::class
    );
  }

  public function deleteWebhookMessage(string $webhook_id, string $webhook_token, string $message_id, WebhookMessageQueryBuilder|array $params = []): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "webhooks/{$webhook_id}/{$webhook_token}/messages/{$message_id}",
      options: [
        'auth' => false,
        'query' => $params
      ]
    );
  }
}
