<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum ApplicationFlag: int
{
  case GATEWAY_PRESENCE = 1 << 12;
  case GATEWAY_PRESENCE_LIMITED = 1 << 13;
  case GATEWAY_GUILD_MEMBERS = 1 << 14;
  case GATEWAY_GUILD_MEMBERS_LIMITED = 1 << 15;
  case VERIFICATION_PENDING_GUILD_LIMIT = 1 << 16;
  case EMBEDDED = 1 << 17;
  case GATEWAY_MESSAGE_CONTENT = 1 << 18;
  case GATEWAY_MESSAGE_CONTENT_LIMITED = 1 << 19;
  case APPLICATION_COMMAND_BADGE = 1 << 23;
  case APPLICATION_AUTO_MODERATION_RULE_CREATE_BADGE = 1 << 6;

    // Additional values (not guaranteed by the public API).
  case EMBEDDED_RELEASED = 1 << 1;
  case MANAGED_EMOJI = 1 << 2;
  case EMBEDDED_IAP = 1 << 3;
  case GROUP_DM_CREATE = 1 << 4;
  case RPC_PRIVATE_BETA = 1 << 5;
  case GAME_PROFILE_DISABLED = 1 << 7;
  case PUBLIC_OAUTH2_CLIENT = 1 << 8;
  case CONTEXTLESS_ACTIVITY = 1 << 9;
  case SOCIAL_LAYER_INTEGRATION_LIMITED = 1 << 10;
  case CLOUD_GAMING_DEMO = 1 << 11;
  case EMBEDDED_FIRST_PARTY = 1 << 20;
  case APPLICATION_COMMAND_MIGRATED = 1 << 21;
  case ACTIVE = 1 << 24;
  case ACTIVE_GRACE_PERIOD = 1 << 25;
  case IFRAME_MODAL = 1 << 26;
  case SOCIAL_LAYER_INTEGRATION = 1 << 27;
  case PROMOTED = 1 << 29;
  case PARTNER = 1 << 30;
  case PARENT = 1 << 33;
  case DISABLE_RELATIONSHIP_ACCESS = 1 << 34;
  case STOREFRONT_ELIGIBLE = 1 << 35;

  public const AUTO_MODERATION_RULE_CREATE_BADGE = self::APPLICATION_AUTO_MODERATION_RULE_CREATE_BADGE;
}
