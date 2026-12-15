<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\OverwriteType;

final class GuildTemplateOverwrite
{
  public int|string $id;
  public OverwriteType $type;
  public int|string $allow;
  public int|string $deny;
}
