<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Soundboard;

use DiscordWrapper\Builder\GetNew;

use InvalidArgumentException;

final class SendSoundboardSoundBuilder
{
  use GetNew;

  private array $data = [];

  public function soundId(string $sound_id): self
  {
    $this->data['sound_id'] = $sound_id;
    return $this;
  }

  public function sourceGuildId(?string $source_guild_id): self
  {
    if ($source_guild_id === null) {
      unset($this->data['source_guild_id']);
    } else {
      $this->data['source_guild_id'] = $source_guild_id;
    }

    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['sound_id']) || $this->data['sound_id'] === '') {
      throw new InvalidArgumentException('Sound ID is required');
    }

    return $this->data;
  }
}
