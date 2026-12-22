<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;

final class IncidentsData
{
  use ResultTrait;

  public ?Carbon $invites_disabled_until;
  public ?Carbon $dms_disabled_until;
  public ?Carbon $dm_spam_detected_at = null;
  public ?Carbon $raid_detected_at = null;
}
