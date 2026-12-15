<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum MessageNotificationLevel: int
{
  case ALL_MESSAGES = 0;
  case ONLY_MENTIONS = 1;

    // Additional values (not guaranteed by the public API).
  case NO_MESSAGES = 2;
  case INHERIT = 3;
}
