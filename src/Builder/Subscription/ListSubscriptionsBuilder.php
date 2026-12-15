<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Subscription;

use DiscordWrapper\Builder\GetNew;

use InvalidArgumentException;

final class ListSubscriptionsBuilder
{
  use GetNew;

  private array $data = [];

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

  public function limit(int $limit): self
  {
    if ($limit < 1 || $limit > 100) {
      throw new InvalidArgumentException('Expected a limit between 1 and 100');
    }

    $this->data['limit'] = $limit;
    return $this;
  }

  public function userId(string $user_id): self
  {
    $this->data['user_id'] = $user_id;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
