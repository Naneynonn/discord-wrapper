<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class Role
{
  use ResultTrait;

  public string $id;
  public string $name;
  public int $color;
  public RoleColors $colors;
  public bool $hoist;
  public ?string $icon = null;
  public ?string $unicode_emoji = null;
  public int $position;
  public string $permissions;
  public bool $managed;
  public bool $mentionable;
  public ?RoleTags $tags = null;
  public int $flags;
}
