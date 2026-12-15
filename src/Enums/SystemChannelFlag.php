<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum SystemChannelFlag: int
{
  case SUPPRESS_JOIN_NOTIFICATIONS = 1 << 0;
  case SUPPRESS_PREMIUM_SUBSCRIPTIONS = 1 << 1;
  case SUPPRESS_GUILD_REMINDER_NOTIFICATIONS = 1 << 2;
  case SUPPRESS_JOIN_NOTIFICATION_REPLIES = 1 << 3;
  case SUPPRESS_ROLE_SUBSCRIPTION_PURCHASE_NOTIFICATIONS = 1 << 4;
  case SUPPRESS_ROLE_SUBSCRIPTION_PURCHASE_NOTIFICATION_REPLIES = 1 << 5;

    // Additional values (not guaranteed by the public API).
  case SUPPRESS_CHANNEL_PROMPT_DEADCHAT = 1 << 7;
  case SUPPRESS_UGC_ADDED_NOTIFICATIONS = 1 << 8;
}
