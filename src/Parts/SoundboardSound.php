<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class SoundboardSound
{
  use ResultTrait;

  public string $name;
  public string $sound_id;
  public float $volume;
  public ?string $emoji_id;
  public ?string $emoji_name;
  public ?string $guild_id = null;
  public bool $available;
  public ?User $user = null;
}
