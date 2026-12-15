<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class IntegrationApplication
{
  public string $id;
  public string $name;
  public ?string $icon;
  public string $description;
  public ?User $bot = null;
}
