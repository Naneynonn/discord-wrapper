<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class GuildBan
{
  use ResultTrait;

  public ?string $reason;
  public User $user;
}
