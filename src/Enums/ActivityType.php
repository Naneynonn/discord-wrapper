<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum ActivityType: int
{
  case PLAYING = 0;
  case STREAMING = 1;
  case LISTENING = 2;
  case WATCHING = 3;
  case CUSTOM = 4;
  case COMPETING = 5;

    // Additional values (not guaranteed by the public API).
  case HANG = 6;

  public const GAME = self::PLAYING;
}
