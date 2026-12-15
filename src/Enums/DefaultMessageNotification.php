<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum DefaultMessageNotification: int
{
  case ALL_MESSAGES = 0;
  case ONLY_MENTIONS = 1;
}
