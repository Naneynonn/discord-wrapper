<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum ApplicationEventWebhookStatus: int
{
  case DISABLED = 1;
  case ENABLED = 2;
  case DISABLED_BY_DISCORD = 3;
}
