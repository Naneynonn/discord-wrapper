<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum MessageSearchSortMode: string
{
  case TIMESTAMP = 'timestamp';
  case RELEVANCE = 'relevance';
}
