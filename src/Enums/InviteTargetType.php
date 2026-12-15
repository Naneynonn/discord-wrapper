<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum InviteTargetType: int
{
  case STREAM = 1;
  case EMBEDDED_APPLICATION = 2;

    // Additional values (not guaranteed by the public API).
  case ROLE_SUBSCRIPTIONS = 3;
  case CREATOR_PAGE = 4;
  case LOBBY = 5;
}
