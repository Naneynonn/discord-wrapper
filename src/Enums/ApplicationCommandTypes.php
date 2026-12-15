<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum ApplicationCommandTypes: int
{
  case CHAT_INPUT = 1;
  case USER = 2;
  case MESSAGE = 3;
  case PRIMARY_ENTRY_POINT = 4;
}
