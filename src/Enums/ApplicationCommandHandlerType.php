<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum ApplicationCommandHandlerType: int
{
  case APP_HANDLER = 1;
  case DISCORD_LAUNCH_ACTIVITY = 2;
}
