<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Builder\MessageBuilder;
use DiscordWrapper\Builder\Message\{GetMessagesBuilder, GetReactionsBuilder, GetPinsBuilder};
use DiscordWrapper\Builder\Guild\MessageSearchBuilder;
use InvalidArgumentException;
use DiscordWrapper\Http\Request;
use DiscordWrapper\Parts\{Message as PartsMessage, GuildMessageSearch, User, ChannelPins};

use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Query;

final readonly class Message extends AbstractRest
{
  public function getChannelMessages(string $channel_id, GetMessagesBuilder|array $params = [], int $ttl = 600): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "channels/{$channel_id}/messages",
      options: ['query' => $params],
      ttl: $ttl,
      part: PartsMessage::class,
      many: true
    );
  }

  public function searchGuildMessages(string $guild_id, MessageSearchBuilder|array $params = []): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/messages/search",
      options: ['query' => Query::build(params: $params)],
      ttl: 0,
      part: GuildMessageSearch::class
    );
  }

  public function getChannelMessage(string $channel_id, string $message_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "channels/{$channel_id}/messages/{$message_id}",
      ttl: $ttl,
      part: PartsMessage::class
    );
  }

  public function createMessage(string $channel_id, MessageBuilder|array $params, bool $multipart = false): PromiseInterface
  {
    if (!is_array($params)) {
      $multipart = $multipart || $params->hasFiles();
      $params = $multipart ? $params->getMultipart(edit: false) : $params->getForCreate();
    }

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "channels/{$channel_id}/messages",
      options: [($multipart ? 'multipart' : 'json') => $params],
      part: PartsMessage::class
    );
  }

  public function crosspostMessage(string $channel_id, string $message_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "channels/{$channel_id}/messages/{$message_id}/crosspost",
      part: PartsMessage::class
    );
  }

  public function createReaction(string $channel_id, string $message_id, string $emoji): PromiseInterface
  {
    $emoji = rawurlencode(rawurldecode($emoji));

    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "channels/{$channel_id}/messages/{$message_id}/reactions/{$emoji}/@me"
    );
  }

  public function deleteOwnReaction(string $channel_id, string $message_id, string $emoji): PromiseInterface
  {
    $emoji = rawurlencode(rawurldecode($emoji));

    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "channels/{$channel_id}/messages/{$message_id}/reactions/{$emoji}/@me"
    );
  }

  public function deleteUserReaction(string $channel_id, string $message_id, string $emoji, string $user_id): PromiseInterface
  {
    $emoji = rawurlencode(rawurldecode($emoji));

    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "channels/{$channel_id}/messages/{$message_id}/reactions/{$emoji}/{$user_id}"
    );
  }

  public function getReactions(string $channel_id, string $message_id, string $emoji, GetReactionsBuilder|array $params = [], int $ttl = 600): PromiseInterface
  {
    $emoji = rawurlencode(rawurldecode($emoji));

    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "channels/{$channel_id}/messages/{$message_id}/reactions/{$emoji}",
      options: ['query' => $params],
      ttl: $ttl,
      part: User::class,
      many: true
    );
  }

  public function deleteAllReactions(string $channel_id, string $message_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "channels/{$channel_id}/messages/{$message_id}/reactions"
    );
  }

  public function deleteAllReactionsForEmoji(string $channel_id, string $message_id, string $emoji): PromiseInterface
  {
    $emoji = rawurlencode(rawurldecode($emoji));

    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "channels/{$channel_id}/messages/{$message_id}/reactions/{$emoji}"
    );
  }

  public function editMessage(string $channel_id, string $message_id, MessageBuilder|array $params, bool $multipart = false): PromiseInterface
  {
    if (!is_array($params)) {
      $multipart = $multipart || $params->hasFiles();
      $params = $multipart ? $params->getMultipart(edit: true) : $params->getForModify();
    }

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "channels/{$channel_id}/messages/{$message_id}",
      options: [($multipart ? 'multipart' : 'json') => $multipart ? $params : ($params ?: new \stdClass())],
      part: PartsMessage::class
    );
  }

  public function deleteMessage(string $channel_id, string $message_id, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "channels/{$channel_id}/messages/{$message_id}",
      options: ['headers' => Request::withAuditLogReason(reason: $reason)]
    );
  }

  public function bulkDeleteMessages(string $channel_id, array $params, ?string $reason = null): PromiseInterface
  {
    if (array_is_list($params)) {
      if (count($params) < 2 || count($params) > 100 || array_any($params, static fn(mixed $id): bool => !is_string($id)) || count(array_unique($params)) !== count($params)) {
        throw new InvalidArgumentException('Expected 2–100 unique message IDs');
      }
      $params = ['messages' => $params];
    }

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "channels/{$channel_id}/messages/bulk-delete",
      options: [
        'json' => $params,
        'headers' => Request::withAuditLogReason(reason: $reason)
      ]
    );
  }

  public function getChannelPins(string $channel_id, GetPinsBuilder|array $params = [], int $ttl = 600): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "channels/{$channel_id}/messages/pins",
      options: ['query' => $params],
      ttl: $ttl,
      part: ChannelPins::class
    );
  }

  public function pinMessage(string $channel_id, string $message_id, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "channels/{$channel_id}/messages/pins/{$message_id}",
      options: ['headers' => Request::withAuditLogReason(reason: $reason)]
    );
  }

  public function unpinMessage(string $channel_id, string $message_id, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "channels/{$channel_id}/messages/pins/{$message_id}",
      options: ['headers' => Request::withAuditLogReason(reason: $reason)]
    );
  }

  /** @deprecated Use getChannelPins() instead. */
  public function getPinnedMessages(string $channel_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "channels/{$channel_id}/pins",
      ttl: $ttl,
      part: PartsMessage::class,
      many: true
    );
  }
}
