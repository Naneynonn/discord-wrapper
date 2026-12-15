<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use InvalidArgumentException;

final class ScheduledEventUsersBuilder
{
  use GetNew;

  private array $data = [];

  public function limit(int $limit): self
  {
    if ($limit < 1 || $limit > 100) {
      throw new InvalidArgumentException('Invalid limit');
    }

    $this->data['limit'] = $limit;
    return $this;
  }

  public function withMember(bool $with_member = true): self
  {
    $this->data['with_member'] = $with_member;
    return $this;
  }

  public function before(string $before): self
  {
    $this->data['before'] = $before;
    return $this;
  }

  public function after(string $after): self
  {
    $this->data['after'] = $after;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
