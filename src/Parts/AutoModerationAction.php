<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\ActionType;

final class AutoModerationAction
{
  public ActionType $type;
  public ?AutoModerationActionMetadata $metadata = null;
}
