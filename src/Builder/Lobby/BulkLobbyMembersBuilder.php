<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Lobby;

use DiscordWrapper\Builder\GetNew;

use InvalidArgumentException;

final class BulkLobbyMembersBuilder
{
  use GetNew;

  private array $data = [];

  public function upsert(string $user_id, ?LobbyMemberBuilder $member = null): self
  {
    return $this->add(['id' => $user_id, ...($member?->get() ?? [])]);
  }

  public function remove(string $user_id): self
  {
    return $this->add(['id' => $user_id, 'remove_member' => true]);
  }

  private function add(array $member): self
  {
    if (count($this->data) >= 25) {
      throw new InvalidArgumentException('A bulk request accepts up to 25 members');
    }

    $this->data[] = $member;
    return $this;
  }

  public function get(): array
  {
    if ($this->data === []) {
      throw new InvalidArgumentException('At least one member is required');
    }

    return $this->data;
  }
}
