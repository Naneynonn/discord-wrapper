<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;
use DiscordWrapper\Enums\InviteTargetUsersJobStatus;

final class InviteTargetUsersJob
{
  use ResultTrait;

  public InviteTargetUsersJobStatus $status;
  public int $total_users;
  public int $processed_users;
  public ?Carbon $created_at = null;
  public ?Carbon $completed_at = null;
  public ?string $error_message = null;
}
