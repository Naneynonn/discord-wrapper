<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum OnboardingMode: int
{
  case ONBOARDING_DEFAULT = 0;
  case ONBOARDING_ADVANCED = 1;
}
