<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum SubscriptionStatus: int
{
  case ACTIVE = 0;
  case INACTIVE = 1;
  case ENDING = 2;
}
