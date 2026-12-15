<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum InteractionCallbackType: int
{
  case PONG = 1;
  case CHANNEL_MESSAGE_WITH_SOURCE = 4;
  case DEFERRED_CHANNEL_MESSAGE_WITH_SOURCE = 5;
  case DEFERRED_UPDATE_MESSAGE = 6;
  case UPDATE_MESSAGE = 7;
  case APPLICATION_COMMAND_AUTOCOMPLETE_RESULT = 8;
  case MODAL = 9;
  case PREMIUM_REQUIRED = 10;
  case LAUNCH_ACTIVITY = 12;

    // Additional values (not guaranteed by the public API).
  case IFRAME_MODAL = 11;
  case SOCIAL_LAYER_SKU_PURCHASE_ELIGIBILITY = 13;
}
