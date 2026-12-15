<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum EmbedType: string
{
  case RICH = 'rich';
  case IMAGE = 'image';
  case VIDEO = 'video';
  case GIFV = 'gifv';
  case ARTICLE = 'article';
  case LINK = 'link';
  case AUDIO = 'audio';
  case POLL_RESULT = 'poll_result';
  case COMPONENTS = 'components';

    // Additional values (not guaranteed by the public API).
  case AGE_VERIFICATION_SYSTEM_NOTIFICATION = 'age_verification_system_notification';
  case AUTO_MODERATION_MESSAGE = 'auto_moderation_message';
  case AUTO_MODERATION_NOTIFICATION = 'auto_moderation_notification';
  case GIFT = 'gift';
  case POST_PREVIEW = 'post_preview';
  case SAFETY_POLICY_NOTICE = 'safety_policy_notice';
  case SAFETY_SYSTEM_NOTIFICATION = 'safety_system_notification';
}
