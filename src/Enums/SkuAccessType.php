<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum SkuAccessType: int
{
  case FULL = 1;
  case EARLY_ACCESS = 2;

  // Additional values (not guaranteed by the public API).
  case VIP_ACCESS = 3;
}
