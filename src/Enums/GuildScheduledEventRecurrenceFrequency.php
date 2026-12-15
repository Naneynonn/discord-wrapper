<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum GuildScheduledEventRecurrenceFrequency: int
{
  case YEARLY = 0;
  case MONTHLY = 1;
  case WEEKLY = 2;
  case DAILY = 3;
}
