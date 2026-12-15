<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class PartialRole
{
  public string $id;
  public string $name;
  public ?int $position = null;
  public ?int $color = null;
  public ?RoleColors $colors = null;
  public ?string $icon = null;
  public ?string $unicode_emoji = null;
}
