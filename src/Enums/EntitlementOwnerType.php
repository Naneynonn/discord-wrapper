<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum EntitlementOwnerType: int
{
  case GUILD = 1;
  case USER = 2;
}
