<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum ActionType: int
{
  case BLOCK_MESSAGE = 1;
  case SEND_ALERT_MESSAGE = 2;
  case TIMEOUT = 3;
  case BLOCK_MEMBER_INTERACTION = 4;

  public const TIMEOUT_USER = self::TIMEOUT;
  public const QUARANTINE_USER = self::BLOCK_MEMBER_INTERACTION;
  public const SENT_ALERT_MESSAGE = self::SEND_ALERT_MESSAGE;
}
