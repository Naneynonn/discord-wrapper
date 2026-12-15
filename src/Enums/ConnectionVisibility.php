<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum ConnectionVisibility: int
{
  case NONE = 0;
  case EVERYONE = 1;
}
