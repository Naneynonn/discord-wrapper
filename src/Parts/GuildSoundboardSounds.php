<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Mapping\ArrayMapping;

final class GuildSoundboardSounds
{
  use ResultTrait;

  /** @var list<SoundboardSound> */
  #[ArrayMapping(SoundboardSound::class)]
  public array $items;
}
