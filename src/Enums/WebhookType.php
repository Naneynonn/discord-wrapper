<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum WebhookType: int
{
  case INCOMING = 1;
  case CHANNEL_FOLLOWER = 2;
  case APPLICATION = 3;
}
