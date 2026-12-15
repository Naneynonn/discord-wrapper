<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use Carbon\Carbon;
use DiscordWrapper\Enums\GuildScheduledEventRecurrenceFrequency;
use DiscordWrapper\Enums\GuildScheduledEventRecurrenceWeekday;
use DiscordWrapper\Enums\GuildScheduledEventRecurrenceMonth;
use InvalidArgumentException;

final class RecurrenceRuleBuilder
{
  use GetNew;

  private array $data = [];

  public function start(Carbon $start): self
  {
    $this->data['start'] = $start->toIso8601String();
    return $this;
  }

  public function frequency(GuildScheduledEventRecurrenceFrequency $frequency): self
  {
    $this->data['frequency'] = $frequency->value;
    return $this;
  }

  public function interval(int $interval): self
  {
    if ($interval < 1 || $interval > 2) {
      throw new InvalidArgumentException('Invalid interval');
    }

    $this->data['interval'] = $interval;
    return $this;
  }

  public function byWeekday(GuildScheduledEventRecurrenceWeekday ...$by_weekday): self
  {
    $this->data['by_weekday'] = array_values(array_unique(array_column($by_weekday, 'value')));
    return $this;
  }

  public function byMonth(GuildScheduledEventRecurrenceMonth ...$by_month): self
  {
    $this->data['by_month'] = array_values(array_unique(array_column($by_month, 'value')));
    return $this;
  }

  public function byNWeekday(int $n, GuildScheduledEventRecurrenceWeekday $day): self
  {
    if ($n < 1 || $n > 5) {
      throw new InvalidArgumentException('Invalid recurrence week');
    }
    $this->data['by_n_weekday'] = [['n' => $n, 'day' => $day->value]];
    return $this;
  }

  public function byMonthDay(int $day): self
  {
    if ($day < 1 || $day > 31) {
      throw new InvalidArgumentException('Invalid month day');
    }
    $this->data['by_month_day'] = [$day];
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['start'], $this->data['frequency'], $this->data['interval'])) {
      throw new InvalidArgumentException('Required parameters are missing');
    }

    $frequency = GuildScheduledEventRecurrenceFrequency::from($this->data['frequency']);
    if ($this->data['interval'] !== 1 && $frequency !== GuildScheduledEventRecurrenceFrequency::WEEKLY) {
      throw new InvalidArgumentException('Only weekly events support interval 2');
    }
    $weekdays = $this->data['by_weekday'] ?? null;
    $monthly = isset($this->data['by_n_weekday']);
    $yearly = isset($this->data['by_month']) || isset($this->data['by_month_day']);
    if ($weekdays !== null) {
      sort($weekdays);
      $daily = [[0,1,2,3,4], [1,2,3,4,5], [0,1,2,3,6], [4,5], [5,6], [0,6]];
      if (($frequency === GuildScheduledEventRecurrenceFrequency::WEEKLY && count($weekdays) !== 1)
        || ($frequency === GuildScheduledEventRecurrenceFrequency::DAILY && !in_array($weekdays, $daily, true))
        || !in_array($frequency, [GuildScheduledEventRecurrenceFrequency::WEEKLY, GuildScheduledEventRecurrenceFrequency::DAILY], true)
        || $monthly || $yearly) {
        throw new InvalidArgumentException('Invalid recurrence weekdays');
      }
    }
    if ($monthly && ($frequency !== GuildScheduledEventRecurrenceFrequency::MONTHLY || $yearly)) {
      throw new InvalidArgumentException('Invalid monthly recurrence');
    }
    if ($yearly && ($frequency !== GuildScheduledEventRecurrenceFrequency::YEARLY || count($this->data['by_month'] ?? []) !== 1 || count($this->data['by_month_day'] ?? []) !== 1)) {
      throw new InvalidArgumentException('Invalid yearly recurrence');
    }

    return $this->data;
  }
}
