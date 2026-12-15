<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;

final class RolePositionsBuilder
{
  use GetNew;

  private array $data = [];

  public function add(string $role_id, ?int $position): self
  {
    $this->data[] = ['id' => $role_id, 'position' => $position];
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
