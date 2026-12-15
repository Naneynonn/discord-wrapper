<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class PrimaryGuild
{
  public ?string $identity_guild_id = null;
  public ?bool $identity_enabled = null;
  public ?string $tag = null;
  public ?string $badge = null;
}
