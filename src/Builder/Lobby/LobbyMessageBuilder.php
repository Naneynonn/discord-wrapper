<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Lobby;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\MessageFlag;

use InvalidArgumentException;

final class LobbyMessageBuilder
{
  use GetNew;

  private array $data = [];

  public function content(string $content): self
  {
    if ($content === '') {
      throw new InvalidArgumentException('Lobby message content must not be empty');
    }

    $this->data['content'] = $content;
    return $this;
  }

  public function metadata(?array $metadata): self
  {
    $this->data['metadata'] = Metadata::map($metadata, total: null, limit: 25, key_limit: 1024, value_limit: 1024);
    return $this;
  }

  public function flags(MessageFlag ...$flags): self
  {
    $value = 0;
    foreach ($flags as $flag) {
      $value |= $flag->value;
    }

    $this->data['flags'] = $value;
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['content'])) {
      throw new InvalidArgumentException('Lobby message content is required');
    }

    return $this->data;
  }
}
