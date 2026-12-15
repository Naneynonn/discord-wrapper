<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use Carbon\Carbon;

final class IncidentActionsBuilder
{
  use GetNew;

  private array $data = [];

  public function invitesDisabledUntil(?Carbon $invites_disabled_until): self
  {
    $this->data['invites_disabled_until'] = $invites_disabled_until?->toIso8601String();
    return $this;
  }

  public function dmsDisabledUntil(?Carbon $dms_disabled_until): self
  {
    $this->data['dms_disabled_until'] = $dms_disabled_until?->toIso8601String();
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
