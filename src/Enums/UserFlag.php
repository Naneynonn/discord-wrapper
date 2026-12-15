<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum UserFlag: int
{
  case STAFF = 1 << 0;
  case PARTNER = 1 << 1;
  case HYPESQUAD = 1 << 2;
  case BUG_HUNTER_LEVEL_1 = 1 << 3;
  case HYPESQUAD_ONLINE_HOUSE_1 = 1 << 6;
  case HYPESQUAD_ONLINE_HOUSE_2 = 1 << 7;
  case HYPESQUAD_ONLINE_HOUSE_3 = 1 << 8;
  case PREMIUM_EARLY_SUPPORTER = 1 << 9;
  case TEAM_PSEUDO_USER = 1 << 10;
  case BUG_HUNTER_LEVEL_2 = 1 << 14;
  case VERIFIED_BOT = 1 << 16;
  case VERIFIED_DEVELOPER = 1 << 17;
  case CERTIFIED_MODERATOR = 1 << 18;
  case BOT_HTTP_INTERACTIONS = 1 << 19;
  case ACTIVE_DEVELOPER = 1 << 22;

    // Additional values (not guaranteed by the public API).
  case MFA_SMS = 1 << 4;
  case PREMIUM_PROMO_DISMISSED = 1 << 5;
  case IS_HUBSPOT_CONTACT = 1 << 11;
  case HAS_UNREAD_URGENT_MESSAGES = 1 << 13;
  case UNDERAGE_DELETED = 1 << 15;
  case SPAMMER = 1 << 20;
  case PROVISIONAL_ACCOUNT = 1 << 23;
  case HIGH_GLOBAL_RATE_LIMIT = 1 << 33;
  case DELETED = 1 << 34;
  case DISABLED_SUSPICIOUS_ACTIVITY = 1 << 35;
  case SELF_DELETED = 1 << 36;
  case PREMIUM_DISCRIMINATOR = 1 << 37;
  case USED_DESKTOP_CLIENT = 1 << 38;
  case USED_WEB_CLIENT = 1 << 39;
  case USED_MOBILE_CLIENT = 1 << 40;
  case DISABLED = 1 << 41;
  case HAS_SESSION_STARTED = 1 << 43;
  case QUARANTINED = 1 << 44;
  case PREMIUM_ELIGIBLE_FOR_UNIQUE_USERNAME = 1 << 47;
  case COLLABORATOR = 1 << 50;
  case RESTRICTED_COLLABORATOR = 1 << 51;
}
