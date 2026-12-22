<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class GuildTrait
{
  public ?string $emoji_id = null;
  public ?string $emoji_name = null;
  public bool $emoji_animated;
  public string $label;
  public int $position;
}
