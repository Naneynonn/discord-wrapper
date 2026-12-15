<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Emoji;

use DiscordWrapper\Builder\GetNew;

use InvalidArgumentException;

final class ModifyEmojiBuilder
{
  use GetNew;

  private array $data = [];

  public function name(string $name): self
  {
    if (preg_match('/\A[A-Za-z0-9_]{2,32}\z/', $name) !== 1) {
      throw new InvalidArgumentException('Emoji name must contain 2–32 letters, digits or underscores');
    }

    $this->data['name'] = $name;
    return $this;
  }

  public function roles(string ...$roleIds): self
  {
    $this->data['roles'] = array_values(array_unique($roleIds));
    return $this;
  }

  public function clearRoles(): self
  {
    $this->data['roles'] = null;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
