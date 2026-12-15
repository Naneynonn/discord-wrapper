<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\MessageActivityType;

final class MessageActivity
{
  public MessageActivityType $type;
  public ?string $party_id = null;
}
