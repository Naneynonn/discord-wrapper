<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Message;

use DiscordWrapper\Builder\GetNew;
use InvalidArgumentException;

final class GetMessagesBuilder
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

  public function around(string $around): self
  {
    $this->data['around'] = $around;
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
    if (count(array_intersect_key($this->data, array_flip(['before', 'after', 'around']))) > 1) {
      throw new InvalidArgumentException('before, after and around are mutually exclusive');
    }

    return $this->data;
  }
}
