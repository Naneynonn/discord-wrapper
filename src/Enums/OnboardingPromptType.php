<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum OnboardingPromptType: int
{
  case MULTIPLE_CHOICE = 0;
  case DROPDOWN = 1;
}
