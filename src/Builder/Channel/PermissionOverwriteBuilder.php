<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Channel;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\{OverwriteType, Permission};

use InvalidArgumentException;

final class PermissionOverwriteBuilder
{
  use GetNew;

  private array $data = [];

  public function type(OverwriteType $type): self
  {
    $this->data['type'] = $type->value;
    return $this;
  }

  public function allow(Permission ...$values): self
  {
    $value = 0;
    foreach ($values as $item) {
      $value |= $item->value;
    }

    $this->data['allow'] = (string) $value;
    return $this;
  }

  public function deny(Permission ...$values): self
  {
    $value = 0;
    foreach ($values as $item) {
      $value |= $item->value;
    }

    $this->data['deny'] = (string) $value;
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['type'])) {
      throw new InvalidArgumentException('Overwrite type is required');
    }

    return $this->data;
  }
}
