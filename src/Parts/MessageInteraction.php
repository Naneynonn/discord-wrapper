<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\InteractionType;

final class MessageInteraction
{
  public string $id;
  public InteractionType $type;
  public string $name;
  public User $user;
  public ?PartialGuildMember $member = null;
}
