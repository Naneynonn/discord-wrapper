<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\OverwriteType;

final class Overwrite
{
  public string $id;
  public OverwriteType $type;
  public string $allow;
  public string $deny;
}
