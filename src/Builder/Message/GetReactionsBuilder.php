<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Message;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\ReactionType;

use InvalidArgumentException;

final class GetReactionsBuilder
{
  use GetNew;

  private array $data = [];

  public function type(ReactionType $type): self
  {
    $this->data['type'] = $type->value;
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
