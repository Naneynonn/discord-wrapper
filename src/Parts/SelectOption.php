<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class SelectOption
{
  public string $label;
  public string $value;
  public ?string $description = null;
  public ?PartialEmoji $emoji = null;
  public ?bool $default = null;
}
