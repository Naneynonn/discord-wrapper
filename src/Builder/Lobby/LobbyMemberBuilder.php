<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Lobby;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\LobbyMemberFlag;

use InvalidArgumentException;

final class LobbyMemberBuilder
{
  use GetNew;

  private array $data = [];

  public function metadata(?array $metadata): self
  {
    $this->data['metadata'] = Metadata::map($metadata);
    return $this;
  }

  public function flags(LobbyMemberFlag ...$flags): self
  {
    $value = 0;
    foreach ($flags as $flag) {
      $value |= $flag->value;
    }

    $this->data['flags'] = $value;
    return $this;
  }

  public function additionalName(?string $additional_name): self
  {
    if ($additional_name !== null && preg_match('/\A.{1,80}\z/us', $additional_name) !== 1) {
      throw new InvalidArgumentException('Additional name must contain 1 to 80 characters');
    }

    $this->data['additional_name'] = $additional_name;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
