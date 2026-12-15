<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use InvalidArgumentException;

final class ListBansBuilder
{
  use GetNew;

  private array $data = [];

  public function limit(int $limit): self
  {
    if ($limit < 1 || $limit > 1000) {
      throw new InvalidArgumentException('Invalid limit');
    }

    $this->data['limit'] = $limit;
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
