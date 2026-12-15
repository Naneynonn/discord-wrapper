<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum ChannelFlag: int
{
  case PINNED = 1 << 1;
  case REQUIRE_TAG = 1 << 4;
  case HIDE_MEDIA_DOWNLOAD_OPTIONS = 1 << 15;
  case CHANNEL_OBFUSCATED = 1 << 17;
  case IS_SPOILER_CHANNEL = 1 << 21;

    // Additional values (not guaranteed by the public API).
  case GUILD_FEED_REMOVED = 1 << 0;
  case ACTIVE_CHANNELS_REMOVED = 1 << 2;
  case IS_SPAM = 1 << 5;
  case IS_GUILD_RESOURCE_CHANNEL = 1 << 7;
  case CLYDE_AI = 1 << 8;
  case IS_SCHEDULED_FOR_DELETION = 1 << 9;
  case SUMMARIES_DISABLED = 1 << 11;
  case IS_ROLE_SUBSCRIPTION_TEMPLATE_PREVIEW_CHANNEL = 1 << 13;
  case IS_BROADCASTING = 1 << 14;
  case IS_JOIN_REQUEST_INTERVIEW_CHANNEL = 1 << 16;
  case IS_MODERATOR_REPORT_CHANNEL = 1 << 19;

  public const OBFUSCATED = self::CHANNEL_OBFUSCATED;
}
