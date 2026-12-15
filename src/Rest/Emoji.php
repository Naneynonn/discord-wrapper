<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Builder\Emoji\{CreateEmojiBuilder, ModifyEmojiBuilder};
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Http\Request;
use DiscordWrapper\Parts\{Emoji as PartsEmoji, ApplicationEmojis};

use GuzzleHttp\Promise\PromiseInterface;

final readonly class Emoji extends AbstractRest
{
  public function listGuildEmojis(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/emojis",
      ttl: $ttl,
      part: PartsEmoji::class,
      many: true
    );
  }

  public function getGuildEmoji(string $guild_id, string $emoji_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/emojis/{$emoji_id}",
      ttl: $ttl,
      part: PartsEmoji::class
    );
  }

  public function createGuildEmoji(string $guild_id, CreateEmojiBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "guilds/{$guild_id}/emojis",
      options: [
        'json' => $params,
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: PartsEmoji::class
    );
  }

  public function modifyGuildEmoji(string $guild_id, string $emoji_id, ModifyEmojiBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}/emojis/{$emoji_id}",
      options: [
        'json' => $params ?: new \stdClass(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: PartsEmoji::class
    );
  }

  public function deleteGuildEmoji(string $guild_id, string $emoji_id, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "guilds/{$guild_id}/emojis/{$emoji_id}",
      options: ['headers' => Request::withAuditLogReason(reason: $reason)]
    );
  }

  public function listApplicationEmojis(string $application_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "applications/{$application_id}/emojis",
      ttl: $ttl,
      part: ApplicationEmojis::class
    );
  }

  public function getApplicationEmoji(string $application_id, string $emoji_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "applications/{$application_id}/emojis/{$emoji_id}",
      ttl: $ttl,
      part: PartsEmoji::class
    );
  }

  public function createApplicationEmoji(string $application_id, CreateEmojiBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->getForApplication();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "applications/{$application_id}/emojis",
      options: ['json' => $params],
      part: PartsEmoji::class
    );
  }

  public function modifyApplicationEmoji(string $application_id, string $emoji_id, string|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : ['name' => $params];

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "applications/{$application_id}/emojis/{$emoji_id}",
      options: ['json' => $params ?: new \stdClass()],
      part: PartsEmoji::class
    );
  }

  public function deleteApplicationEmoji(string $application_id, string $emoji_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "applications/{$application_id}/emojis/{$emoji_id}"
    );
  }
}
