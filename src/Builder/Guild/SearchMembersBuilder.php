<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use InvalidArgumentException;

final class SearchMembersBuilder
{
  use GetNew;

  private array $data = [];

  public function query(string $query): self
  {
    $this->data['query'] = $query;
    return $this;
  }

  public function limit(int $limit): self
  {
    if ($limit < 1 || $limit > 1000) {
      throw new InvalidArgumentException('Invalid limit');
    }

    $this->data['limit'] = $limit;
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['query'])) {
      throw new InvalidArgumentException('Required parameters are missing');
    }

    return $this->data;
  }
}
