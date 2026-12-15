<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Invite;

use DiscordWrapper\Builder\GetNew;

final class GetInviteBuilder
{
  use GetNew;

  private array $data = [];

  public function withCounts(bool $with_counts = true): self
  {
    $this->data['with_counts'] = $with_counts;
    return $this;
  }

  public function guildScheduledEventId(string $guild_scheduled_event_id): self
  {
    $this->data['guild_scheduled_event_id'] = $guild_scheduled_event_id;
    return $this;
  }

  // Additional parameter (not guaranteed by the public API).
  public function withPermissions(bool $with_permissions = true): self
  {
    $this->data['with_permissions'] = $with_permissions;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
