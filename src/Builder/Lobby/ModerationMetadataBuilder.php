<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Lobby;

use DiscordWrapper\Builder\GetNew;

final class ModerationMetadataBuilder
{
  use GetNew;

  private array $data = [];

  public function set(string $key, string $value): self
  {
    $data = $this->data;
    $data[$key] = $value;
    Metadata::map($data, total: null, limit: 5, key_limit: 1024, value_limit: 2000);
    $this->data = $data;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
