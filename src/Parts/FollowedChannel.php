<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class FollowedChannel
{
  use ResultTrait;

  public string $channel_id;
  public string $webhook_id;
}
