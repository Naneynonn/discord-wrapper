<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum InviteType: int
{
  case GUILD = 0;
  case GROUP_DM = 1;
  case FRIEND = 2;
}
