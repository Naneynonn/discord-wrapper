<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\GuildScheduledEventRecurrenceWeekday;

final class GuildScheduledEventRecurrenceNWeekday
{
  public int $n;
  public GuildScheduledEventRecurrenceWeekday $day;
}
