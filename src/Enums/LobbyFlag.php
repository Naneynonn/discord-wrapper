<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum LobbyFlag: int
{
  // Additional values (not guaranteed by the public API).
  case REQUIRE_APPLICATION_AUTHORIZATION = 1 << 0;
}
