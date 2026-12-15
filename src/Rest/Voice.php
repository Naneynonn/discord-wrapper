<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Builder\Voice\VoiceStateBuilder;
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Parts\{VoiceRegion, VoiceState};

use GuzzleHttp\Promise\PromiseInterface;

final readonly class Voice extends AbstractRest
{
  public function listVoiceRegions(int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: 'voice/regions',
      ttl: $ttl,
      part: VoiceRegion::class,
      many: true
    );
  }

  public function getCurrentUserVoiceState(string $guild_id, int $ttl = 0): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/voice-states/@me",
      ttl: $ttl,
      part: VoiceState::class
    );
  }

  public function getUserVoiceState(string $guild_id, string $user_id, int $ttl = 0): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/voice-states/{$user_id}",
      ttl: $ttl,
      part: VoiceState::class
    );
  }

  public function modifyCurrentUserVoiceState(string $guild_id, VoiceStateBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}/voice-states/@me",
      options: ['json' => $params ?: new \stdClass()]
    );
  }

  public function modifyUserVoiceState(string $guild_id, string $user_id, VoiceStateBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->getForUser();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}/voice-states/{$user_id}",
      options: ['json' => $params ?: new \stdClass()]
    );
  }
}
