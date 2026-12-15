<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\ActivityLocationKind;

final class ActivityLocation
{
  public string $id;
  public ActivityLocationKind $kind;
  public string $channel_id;
  public ?string $guild_id = null;
}
