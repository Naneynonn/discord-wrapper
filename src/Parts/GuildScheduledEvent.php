<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;
use DiscordWrapper\Enums\{GuildScheduledEventPrivacyLevel, GuildScheduledEventStatus, GuildScheduledEventEntityType};

final class GuildScheduledEvent
{
  use ResultTrait;

  public string $id;
  public string $guild_id;
  public ?string $channel_id;
  public ?string $creator_id = null;
  public string $name;
  public ?string $description = null;
  public Carbon $scheduled_start_time;
  public ?Carbon $scheduled_end_time;
  public GuildScheduledEventPrivacyLevel $privacy_level;
  public GuildScheduledEventStatus $status;
  public GuildScheduledEventEntityType $entity_type;
  public ?string $entity_id;
  public ?GuildScheduledEventEntityMetadata $entity_metadata;
  public ?User $creator = null;
  public ?int $user_count = null;
  public ?string $image = null;
  public ?GuildScheduledEventRecurrenceRule $recurrence_rule = null;
}
