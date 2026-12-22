<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class WidgetSettings
{
  use ResultTrait;

  public bool $enabled;
  public ?string $channel_id;
}
