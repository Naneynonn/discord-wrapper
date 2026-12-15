<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum EntitlementType: int
{
  case PURCHASE = 1;
  case PREMIUM_SUBSCRIPTION = 2;
  case DEVELOPER_GIFT = 3;
  case TEST_MODE_PURCHASE = 4;
  case FREE_PURCHASE = 5;
  case USER_GIFT = 6;
  case PREMIUM_PURCHASE = 7;
  case APPLICATION_SUBSCRIPTION = 8;

  // Additional values (not guaranteed by the public API).
  case FREE_STAFF_PURCHASE = 9;
  case QUEST_REWARD = 10;
  case FRACTIONAL_REDEMPTION = 11;
  case VIRTUAL_CURRENCY_REDEMPTION = 12;
  case GUILD_POWERUP = 13;
}
