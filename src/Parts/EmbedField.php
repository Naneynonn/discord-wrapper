<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class EmbedField
{
  public string $name;
  public string $value;
  public ?bool $inline = null;
}
