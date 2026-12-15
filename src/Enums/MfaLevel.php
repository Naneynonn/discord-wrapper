<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum MfaLevel: int
{
  case NONE = 0;
  case ELEVATED = 1;
}
