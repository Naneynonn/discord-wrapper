<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum AllowedMentionType: string
{
  case USERS = 'users';
  case ROLES = 'roles';
  case EVERYONE = 'everyone';
}
