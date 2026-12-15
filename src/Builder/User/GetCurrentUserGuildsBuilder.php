<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\User;

use DiscordWrapper\Builder\GetNew;

use InvalidArgumentException;

final class GetCurrentUserGuildsBuilder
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
    if ($limit < 1 || $limit > 200) {
      throw new InvalidArgumentException('Expected a limit between 1 and 200');
    }

    $this->data['limit'] = $limit;
    return $this;
  }

  public function shard(int $shard): self
  {
    if ($shard < 0) {
      throw new InvalidArgumentException('Shard must be non-negative');
    }

    $this->data['shard'] = $shard;
    return $this;
  }

  public function withCounts(bool $enabled = true): self
  {
    $this->data['with_counts'] = $enabled;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
