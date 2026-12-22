<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum GuildVisibility: int
{
  case PUBLIC = 1;
  case RESTRICTED = 2;
  case PUBLIC_WITH_RECRUITMENT = 3;
}
