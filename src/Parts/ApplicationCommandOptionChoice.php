<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class ApplicationCommandOptionChoice
{
  public string $name;
  public ?array $name_localizations = null;
  public string|int|float $value;
}
