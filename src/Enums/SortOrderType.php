<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum SortOrderType: int
{
  case LATEST_ACTIVITY = 0;
  case CREATION_DATE = 1;
}
