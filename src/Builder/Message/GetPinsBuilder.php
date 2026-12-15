<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Message;

use DiscordWrapper\Builder\GetNew;
use Carbon\Carbon;

use InvalidArgumentException;

final class GetPinsBuilder
{
  use GetNew;

  private array $data = [];

  public function before(Carbon $before): self
  {
    $this->data['before'] = $before->toIso8601String();
    return $this;
  }

  public function limit(int $limit): self
  {
    if ($limit < 1 || $limit > 50) {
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
