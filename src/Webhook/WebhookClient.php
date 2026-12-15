<?php

declare(strict_types=1);

namespace DiscordWrapper\Webhook;

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\MessageBuilder;
use DiscordWrapper\Builder\Webhook\WebhookMessageBuilder;
use DiscordWrapper\Enums\MessageFlag;

use Uri\WhatWg\Url;
use GuzzleHttp\Promise\PromiseInterface;

use InvalidArgumentException;

final readonly class WebhookClient
{
  private DiscordWrapper $api;
  private string $webhookId;
  private string $webhookToken;

  public function __construct(string $url, ?array $proxy = null, bool $retry = true, bool $raw = false)
  {
    [$this->webhookId, $this->webhookToken] = self::parseWebhookUrl(url: $url);
    $this->api = new DiscordWrapper(proxy: $proxy, retry: $retry, raw: $raw);
  }

  public function send(WebhookMessageBuilder|WebhookMessage|MessageBuilder|array $message, bool $wait = false, ?string $threadId = null): PromiseInterface
  {
    if ($message instanceof WebhookMessageBuilder) {
      $params = $message->getOptions();
      $params['query'] += ['wait' => $wait ? 'true' : 'false'];
      if ($threadId !== null) {
        $params['query']['thread_id'] = $threadId;
      }
    } else {
      $payload = self::payload(message: $message);
      $params = [
        'json' => $payload ?: new \stdClass(),
        'query' => ['wait' => $wait ? 'true' : 'false'] + self::query(payload: $payload, threadId: $threadId)
      ];
    }

    return $this->api->webhook->executeWebhook(
      webhook_id: $this->webhookId,
      webhook_token: $this->webhookToken,
      params: $params
    );
  }

  public function edit(string $messageId, WebhookMessageBuilder|WebhookMessage|MessageBuilder|array $message, ?string $threadId = null): PromiseInterface
  {
    if ($message instanceof WebhookMessageBuilder) {
      $params = $message->getOptions(edit: true);
      if ($threadId !== null) {
        $params['query']['thread_id'] = $threadId;
      }
    } else {
      $payload = self::payload(message: $message);

      if (!is_array($message)) {
        unset($payload['username'], $payload['avatar_url'], $payload['tts'], $payload['thread_name']);
      }

      if ((($payload['flags'] ?? 0) & MessageFlag::IS_COMPONENTS_V2->value) !== 0) {
        $payload += ['content' => null, 'embeds' => []];
      }

      $params = [
        'json' => $payload ?: new \stdClass(),
        'query' => self::query(payload: $payload, threadId: $threadId)
      ];
    }

    return $this->api->webhook->editWebhookMessage(
      webhook_id: $this->webhookId,
      webhook_token: $this->webhookToken,
      message_id: $messageId,
      params: $params
    );
  }

  public function delete(string $messageId, ?string $threadId = null): PromiseInterface
  {
    return $this->api->webhook->deleteWebhookMessage(
      webhook_id: $this->webhookId,
      webhook_token: $this->webhookToken,
      message_id: $messageId,
      params: $threadId === null ? [] : ['thread_id' => $threadId]
    );
  }

  public function get(string $messageId, ?string $threadId = null): PromiseInterface
  {
    return $this->api->webhook->getWebhookMessage(
      webhook_id: $this->webhookId,
      webhook_token: $this->webhookToken,
      message_id: $messageId,
      params: $threadId === null ? [] : ['thread_id' => $threadId]
    );
  }

  private static function payload(WebhookMessage|MessageBuilder|array $message): array
  {
    return is_array($message) ? $message : $message->toArray();
  }

  private static function query(array $payload, ?string $threadId): array
  {
    $query = $threadId === null ? [] : ['thread_id' => $threadId];

    if (array_key_exists('components', $payload)) {
      $query['with_components'] = 'true';
    }

    return $query;
  }

  private static function parseWebhookUrl(string $url): array
  {
    $uri = Url::parse($url);
    $hosts = ['discord.com', 'discordapp.com', 'canary.discord.com', 'ptb.discord.com', 'canary.discordapp.com', 'ptb.discordapp.com'];

    if ($uri !== null && $uri->getScheme() === 'https' && in_array($uri->getAsciiHost(), $hosts, true) && $uri->getUsername() === null && $uri->getPassword() === null && $uri->getPort() === null && preg_match('#^/api(?:/v\d+)?/webhooks/(\d+)/([a-zA-Z0-9_-]+)/?$#D', $uri->getPath(), $match)) {
      return [$match[1], $match[2]];
    }

    throw new InvalidArgumentException('Invalid Discord webhook URL');
  }
}
