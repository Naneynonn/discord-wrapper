<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class GuildScheduledEventUser
{
  public string $guild_scheduled_event_id;
  public User $user;
  public ?GuildMember $member = null;
}
