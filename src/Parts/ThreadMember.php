<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;

final class ThreadMember
{
  use ResultTrait;

  public ?string $id = null;
  public ?string $user_id = null;
  public Carbon $join_timestamp;
  public int $flags;
  public ?GuildMember $member = null;
}
