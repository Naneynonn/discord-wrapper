<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum MessageReferenceType: int
{
  case DEFAULT = 0;
  case FORWARD = 1;
}
