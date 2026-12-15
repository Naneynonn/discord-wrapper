<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum OverwriteType: int
{
  case ROLE = 0;
  case MEMBER = 1;
}
