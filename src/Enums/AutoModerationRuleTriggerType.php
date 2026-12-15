<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum AutoModerationRuleTriggerType: int
{
  case KEYWORD = 1;
  case SPAM = 3;
  case KEYWORD_PRESET = 4;
  case MENTION_SPAM = 5;
  case MEMBER_PROFILE = 6;

    // Additional values (not guaranteed by the public API).
  case GUILD_POLICY = 7;

  public const USER_PROFILE = self::MEMBER_PROFILE;
}
