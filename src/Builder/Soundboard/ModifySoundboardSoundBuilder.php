<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Soundboard;

use DiscordWrapper\Builder\GetNew;

final class ModifySoundboardSoundBuilder
{
  use GetNew;
  use SoundboardOptions;

  public function get(): array
  {
    return $this->data;
  }
}
