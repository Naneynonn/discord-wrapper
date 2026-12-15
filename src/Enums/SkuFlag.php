<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum SkuFlag: int
{
  case AVAILABLE = 1 << 2;
  case GUILD_SUBSCRIPTION = 1 << 7;
  case USER_SUBSCRIPTION = 1 << 8;

  // Additional values (not guaranteed by the public API).
  case PREMIUM_PURCHASE = 1 << 0;
  case HAS_FREE_PREMIUM_CONTENT = 1 << 1;
  case PREMIUM_AND_DISTRIBUTION = 1 << 3;
  case STICKER = 1 << 4;
  case GUILD_ROLE = 1 << 5;
  case AVAILABLE_FOR_SUBSCRIPTION_GIFTING = 1 << 6;
  case CREATOR_MONETIZATION = 1 << 9;
  case GUILD_PRODUCT = 1 << 10;
  case AVAILABLE_FOR_APPLICATION_GIFTING = 1 << 11;
}
