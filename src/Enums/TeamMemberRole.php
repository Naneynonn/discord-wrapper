<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum TeamMemberRole: string
{
  case ADMIN = 'admin';
  case DEVELOPER = 'developer';
  case READ_ONLY = 'read_only';
}
