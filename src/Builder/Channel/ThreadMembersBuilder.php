<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Channel;

use DiscordWrapper\Builder\GetNew;
use InvalidArgumentException;

final class ThreadMembersBuilder
{
  use GetNew;

  private array $data = [];

  public function withMember(bool $with_member = true): self
  {
    $this->data['with_member'] = $with_member;
    return $this;
  }

  public function after(string $after): self
  {
    $this->data['after'] = $after;
    return $this;
  }

  public function limit(int $limit): self
  {
    if ($limit < 1 || $limit > 100) {
      throw new InvalidArgumentException('Invalid limit');
    }

    $this->data['limit'] = $limit;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
