<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum LobbyMemberFlag: int
{
  case CAN_LINK_LOBBY = 1 << 0;
}
