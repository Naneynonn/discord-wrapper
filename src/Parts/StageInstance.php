<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\PrivacyLevel;

final class StageInstance
{
  use ResultTrait;

  public string $id;
  public string $guild_id;
  public string $channel_id;
  public string $topic;
  public PrivacyLevel $privacy_level;
  public ?bool $discoverable_disabled = null;
  public ?string $guild_scheduled_event_id;
  public ?string $invite_code = null;
}
