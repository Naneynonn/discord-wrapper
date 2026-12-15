<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum MessageFlag: int
{
  case CROSSPOSTED = 1 << 0;
  case IS_CROSSPOST = 1 << 1;
  case SUPPRESS_EMBEDS = 1 << 2;
  case SOURCE_MESSAGE_DELETED = 1 << 3;
  case URGENT = 1 << 4;
  case HAS_THREAD = 1 << 5;
  case EPHEMERAL = 1 << 6;
  case LOADING = 1 << 7;
  case FAILED_TO_MENTION_SOME_ROLES_IN_THREAD = 1 << 8;
  case SUPPRESS_NOTIFICATIONS = 1 << 12;
  case IS_VOICE_MESSAGE = 1 << 13;
  case IS_COMPONENTS_V2 = 1 << 15;
  case HAS_SNAPSHOT = 1 << 14;

  // Additional values (not guaranteed by the public API).
  case GUILD_FEED_HIDDEN = 1 << 9;
  case SHOULD_SHOW_LINK_NOT_DISCORD_WARNING = 1 << 10;
  case SENT_BY_SOCIAL_LAYER_INTEGRATION = 1 << 16;
  case HIDDEN_SUSPENDED_USER = 1 << 17;
  case IS_FIRST_BOOSTER = 1 << 18;
  case IS_GUILD_OFFICIAL = 1 << 19;

  public const FAILED_TO_MENTION_SOME_ROLES = self::FAILED_TO_MENTION_SOME_ROLES_IN_THREAD;
}
