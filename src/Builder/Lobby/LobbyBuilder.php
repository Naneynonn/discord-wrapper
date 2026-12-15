<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Lobby;

use DiscordWrapper\Builder\GetNew;

use InvalidArgumentException;

final class LobbyBuilder
{
  use GetNew;
  use LobbyOptions;

  private array $data = [];

  public function metadata(?array $metadata): self
  {
    $this->data['metadata'] = Metadata::map($metadata);
    return $this;
  }

  public function addMember(string $user_id, ?LobbyMemberBuilder $member = null): self
  {
    if (count($this->data['members'] ?? []) >= 25) {
      throw new InvalidArgumentException('A lobby request accepts up to 25 members');
    }

    $this->data['members'][] = ['id' => $user_id, ...($member?->get() ?? [])];
    return $this;
  }

  public function clearMembers(): self
  {
    $this->data['members'] = [];
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
