<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum GuildMemberFlag: int
{
  case DID_REJOIN = 1 << 0;
  case COMPLETED_ONBOARDING = 1 << 1;
  case BYPASSES_VERIFICATION = 1 << 2;
  case STARTED_ONBOARDING = 1 << 3;
  case IS_GUEST = 1 << 4;
  case STARTED_HOME_ACTIONS = 1 << 5;
  case COMPLETED_HOME_ACTIONS = 1 << 6;
  case AUTOMOD_QUARANTINED_USERNAME = 1 << 7;
  case DM_SETTINGS_UPSELL_ACKNOWLEDGED = 1 << 9;
  case AUTOMOD_QUARANTINED_GUILD_TAG = 1 << 10;
}
