<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class GuildTemplateRole
{
  public int|string $id;
  public string $name;
  public int|string $permissions;
  public ?int $color = null;
  public ?RoleColors $colors = null;
  public ?bool $hoist = null;
  public ?bool $mentionable = null;
  public ?int $position = null;
  public ?string $icon = null;
  public ?string $unicode_emoji = null;
}
