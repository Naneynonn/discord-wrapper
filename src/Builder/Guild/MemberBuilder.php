<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use Carbon\Carbon;
use DiscordWrapper\Enums\GuildMemberFlag;
use InvalidArgumentException;

final class MemberBuilder
{
  use GetNew;

  private array $data = [];

  public function nick(?string $nick): self
  {
    $this->data['nick'] = $nick;
    return $this;
  }

  public function roles(string ...$roles): self
  {
    $this->data['roles'] = array_values(array_unique($roles));
    return $this;
  }

  public function mute(bool $mute = true): self
  {
    $this->data['mute'] = $mute;
    return $this;
  }

  public function deaf(bool $deaf = true): self
  {
    $this->data['deaf'] = $deaf;
    return $this;
  }

  public function channelId(?string $channel_id): self
  {
    $this->data['channel_id'] = $channel_id;
    return $this;
  }

  public function communicationDisabledUntil(?Carbon $communication_disabled_until): self
  {
    $this->data['communication_disabled_until'] = $communication_disabled_until?->toIso8601String();
    return $this;
  }

  public function flags(GuildMemberFlag|int ...$values): self
  {
    $flags = 0;
    foreach ($values as $item) {
      $value = is_int($item) ? $item : $item->value;
      if ($value < 0) {
        throw new InvalidArgumentException('Invalid flags');
      }
      $flags |= $value;
    }

    $this->data['flags'] = $flags;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
