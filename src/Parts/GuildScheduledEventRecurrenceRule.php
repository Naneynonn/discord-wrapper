<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;
use DiscordWrapper\Enums\{GuildScheduledEventRecurrenceFrequency, GuildScheduledEventRecurrenceWeekday, GuildScheduledEventRecurrenceMonth};
use DiscordWrapper\Mapping\ArrayMapping;

final class GuildScheduledEventRecurrenceRule
{
  public Carbon $start;
  public ?Carbon $end = null;
  public GuildScheduledEventRecurrenceFrequency $frequency;
  public int $interval;
  public ?array $by_month_day = null;
  public ?array $by_year_day = null;
  public ?int $count = null;

  /** @var GuildScheduledEventRecurrenceWeekday[]|null */
  #[ArrayMapping(GuildScheduledEventRecurrenceWeekday::class)]
  public ?array $by_weekday = null;

  /** @var GuildScheduledEventRecurrenceNWeekday[]|null */
  #[ArrayMapping(GuildScheduledEventRecurrenceNWeekday::class)]
  public ?array $by_n_weekday = null;

  /** @var GuildScheduledEventRecurrenceMonth[]|null */
  #[ArrayMapping(GuildScheduledEventRecurrenceMonth::class)]
  public ?array $by_month = null;
}
