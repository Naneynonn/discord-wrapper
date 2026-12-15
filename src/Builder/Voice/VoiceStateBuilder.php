<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Voice;

use DiscordWrapper\Builder\GetNew;
use Carbon\Carbon;
use InvalidArgumentException;

final class VoiceStateBuilder
{
  use GetNew;

  private array $data = [];

  public function channelId(string $channel_id): self
  {
    $this->data['channel_id'] = $channel_id;
    return $this;
  }

  public function suppress(bool $suppress = true): self
  {
    $this->data['suppress'] = $suppress;
    return $this;
  }

  public function requestToSpeakTimestamp(?Carbon $request_to_speak_timestamp): self
  {
    $this->data['request_to_speak_timestamp'] = $request_to_speak_timestamp?->toIso8601String();
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }

  public function getForUser(): array
  {
    if (array_key_exists('request_to_speak_timestamp', $this->data)) {
      throw new InvalidArgumentException('Only the current user can request to speak');
    }
    return $this->data;
  }
}
