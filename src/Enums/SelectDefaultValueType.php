<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum SelectDefaultValueType: string
{
  case USER = 'user';
  case ROLE = 'role';
  case CHANNEL = 'channel';
}
