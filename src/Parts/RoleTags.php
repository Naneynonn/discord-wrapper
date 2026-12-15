<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class RoleTags
{
  public ?string $bot_id = null;
  public ?string $integration_id = null;
  public ?string $subscription_listing_id = null;

  public bool $premium_subscriber = false {
    set (?bool $value) => $value === null || $value;
  }

  public bool $available_for_purchase = false {
    set (?bool $value) => $value === null || $value;
  }

  public bool $guild_connections = false {
    set (?bool $value) => $value === null || $value;
  }
}
