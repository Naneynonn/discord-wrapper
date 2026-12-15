<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum SkuType: int
{
  case DURABLE = 2;
  case CONSUMABLE = 3;
  case SUBSCRIPTION = 5;
  case SUBSCRIPTION_GROUP = 6;

  // Additional values (not guaranteed by the public API).
  case DURABLE_PRIMARY = 1;
  case BUNDLE = 4;
}
