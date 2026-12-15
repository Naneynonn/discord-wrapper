<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\ChannelType;

final class PartialChannel
{
  public string $id;
  public ?ChannelType $type = null;
  public ?string $name = null;
}
