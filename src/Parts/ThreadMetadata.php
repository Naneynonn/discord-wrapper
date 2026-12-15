<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;
use DiscordWrapper\Enums\ThreadAutoArchiveDuration;

final class ThreadMetadata
{
  public bool $archived;
  public ThreadAutoArchiveDuration $auto_archive_duration;
  public Carbon $archive_timestamp;
  public bool $locked;
  public ?bool $invitable = null;
  public ?Carbon $create_timestamp = null;
}
