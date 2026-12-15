<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Lobby;

use DiscordWrapper\Builder\GetNew;

use InvalidArgumentException;

final class CreateOrJoinLobbyBuilder
{
  use GetNew;
  use LobbyOptions;

  private array $data = [];

  public function secret(string $secret): self
  {
    if (preg_match('/\A.{1,250}\z/us', $secret) !== 1) {
      throw new InvalidArgumentException('Lobby secret must contain 1 to 250 characters');
    }

    $this->data['secret'] = $secret;
    return $this;
  }

  public function lobbyMetadata(?array $metadata): self
  {
    $this->data['lobby_metadata'] = Metadata::map($metadata);
    return $this;
  }

  public function memberMetadata(?array $metadata): self
  {
    $this->data['member_metadata'] = Metadata::map($metadata);
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['secret'])) {
      throw new InvalidArgumentException('Lobby secret is required');
    }

    return $this->data;
  }
}
