<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum SkuFeature: int
{
  case SINGLE_PLAYER = 1;
  case ONLINE_MULTIPLAYER = 2;
  case LOCAL_MULTIPLAYER = 3;
  case PVP = 4;
  case LOCAL_COOP = 5;
  case CROSS_PLATFORM = 6;
  case RICH_PRESENCE = 7;
  case DISCORD_GAME_INVITES = 8;
  case SPECTATOR_MODE = 9;
  case CONTROLLER_SUPPORT = 10;
  case CLOUD_SAVES = 11;
  case ONLINE_COOP = 12;
  case SECURE_NETWORKING = 13;
}
