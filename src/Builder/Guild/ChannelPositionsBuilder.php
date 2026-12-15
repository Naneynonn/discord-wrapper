<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use InvalidArgumentException;

final class ChannelPositionsBuilder
{
  use GetNew;

  private array $data = [];

  public function add(string $channel_id, ?int $position): self
  {
    $this->data[] = ['id' => $channel_id, 'position' => $position];
    return $this;
  }

  public function move(string $channel_id, ?string $parent_id, ?int $position = null, ?bool $lock_permissions = null): self
  {
    if (array_any($this->data, static fn(array $item): bool => array_key_exists('parent_id', $item))) {
      throw new InvalidArgumentException('Only one parent change is allowed');
    }

    $item = ['id' => $channel_id, 'parent_id' => $parent_id];
    if ($position !== null) {
      $item['position'] = $position;
    }
    if ($lock_permissions !== null) {
      $item['lock_permissions'] = $lock_permissions;
    }
    $this->data[] = $item;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
