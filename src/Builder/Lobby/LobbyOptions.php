<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Lobby;

use DiscordWrapper\Enums\LobbyFlag;
use InvalidArgumentException;

trait LobbyOptions
{
  public function idleTimeoutSeconds(int $idle_timeout_seconds): self
  {
    if ($idle_timeout_seconds < 5 || $idle_timeout_seconds > 604800) {
      throw new InvalidArgumentException('Idle timeout must be between 5 and 604800 seconds');
    }

    $this->data['idle_timeout_seconds'] = $idle_timeout_seconds;
    return $this;
  }

  // Additional parameter (not guaranteed by the public API).
  public function flags(LobbyFlag ...$flags): self
  {
    $value = 0;
    foreach ($flags as $flag) {
      $value |= $flag->value;
    }

    $this->data['flags'] = $value;
    return $this;
  }
}
