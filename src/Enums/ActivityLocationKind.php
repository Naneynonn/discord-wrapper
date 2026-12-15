<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum ActivityLocationKind: string
{
  case GUILD_CHANNEL = 'gc';
  case PRIVATE_CHANNEL = 'pc';
}
