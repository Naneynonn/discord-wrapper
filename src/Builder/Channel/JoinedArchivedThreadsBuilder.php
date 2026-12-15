<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Channel;

use DiscordWrapper\Builder\GetNew;
use InvalidArgumentException;

final class JoinedArchivedThreadsBuilder
{
  use GetNew;

  private array $data = [];

  public function before(string $before): self
  {
    $this->data['before'] = $before;
    return $this;
  }

  public function limit(int $limit): self
  {
    if ($limit < 1) {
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
