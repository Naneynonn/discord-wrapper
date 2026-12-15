<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class WelcomeScreenChannel
{
  public string $channel_id;
  public string $description;
  public ?string $emoji_id;
  public ?string $emoji_name;
}
