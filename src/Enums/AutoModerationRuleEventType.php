<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum AutoModerationRuleEventType: int
{
  case MESSAGE_SEND = 1;
  case MEMBER_UPDATE = 2;

  public const GUILD_MEMBER_EVENT = self::MEMBER_UPDATE;
}
