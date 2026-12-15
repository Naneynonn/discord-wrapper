<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum DynamicFieldType: int
{
  case STRING = 1;
  case NUMBER = 2;
  case MEDIA = 3;
}
