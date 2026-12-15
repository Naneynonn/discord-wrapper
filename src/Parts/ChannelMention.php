<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\ChannelType;

final class ChannelMention
{
  public string $id;
  public string $guild_id;
  public ChannelType $type;
  public string $name;
}
