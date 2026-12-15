<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Builder\Soundboard\{CreateSoundboardSoundBuilder, ModifySoundboardSoundBuilder, SendSoundboardSoundBuilder};
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Http\Request;
use DiscordWrapper\Parts\{SoundboardSound, GuildSoundboardSounds};

use GuzzleHttp\Promise\PromiseInterface;

final readonly class Soundboard extends AbstractRest
{
  public function sendSoundboardSound(string $channel_id, SendSoundboardSoundBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "channels/{$channel_id}/send-soundboard-sound",
      options: ['json' => $params]
    );
  }

  public function listDefaultSoundboardSounds(int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: 'soundboard-default-sounds',
      ttl: $ttl,
      part: SoundboardSound::class,
      many: true
    );
  }

  public function listGuildSoundboardSounds(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/soundboard-sounds",
      ttl: $ttl,
      part: GuildSoundboardSounds::class
    );
  }

  public function getGuildSoundboardSound(string $guild_id, string $sound_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/soundboard-sounds/{$sound_id}",
      ttl: $ttl,
      part: SoundboardSound::class
    );
  }

  public function createGuildSoundboardSound(string $guild_id, CreateSoundboardSoundBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "guilds/{$guild_id}/soundboard-sounds",
      options: [
        'json' => $params,
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: SoundboardSound::class
    );
  }

  public function modifyGuildSoundboardSound(string $guild_id, string $sound_id, ModifySoundboardSoundBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}/soundboard-sounds/{$sound_id}",
      options: [
        'json' => $params ?: new \stdClass(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: SoundboardSound::class
    );
  }

  public function deleteGuildSoundboardSound(string $guild_id, string $sound_id, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "guilds/{$guild_id}/soundboard-sounds/{$sound_id}",
      options: ['headers' => Request::withAuditLogReason(reason: $reason)]
    );
  }
}
