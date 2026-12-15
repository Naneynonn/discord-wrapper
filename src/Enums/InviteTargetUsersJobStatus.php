<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum InviteTargetUsersJobStatus: int
{
  case UNSPECIFIED = 0;
  case PROCESSING = 1;
  case COMPLETED = 2;
  case FAILED = 3;
}
