<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum InviteFlag: int
{
  case IS_GUEST_INVITE = 1 << 0;
}
