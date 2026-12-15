<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum UserPremiumType: int
{
  case NONE = 0;
  case NITRO_CLASSIC = 1;
  case NITRO = 2;
  case NITRO_BASIC = 3;
}
