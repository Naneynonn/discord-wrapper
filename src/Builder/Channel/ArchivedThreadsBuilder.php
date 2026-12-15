<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Channel;

use DiscordWrapper\Builder\GetNew;
use DateTimeInterface;
use InvalidArgumentException;

final class ArchivedThreadsBuilder
{
  use GetNew;

  private array $data = [];

  public function before(DateTimeInterface|string $before): self
  {
    $this->data['before'] = $before instanceof DateTimeInterface ? $before->format(DATE_ATOM) : $before;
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
