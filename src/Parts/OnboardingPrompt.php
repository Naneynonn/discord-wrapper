<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\OnboardingPromptType;
use DiscordWrapper\Mapping\ArrayMapping;

final class OnboardingPrompt
{
  public string $id;
  public OnboardingPromptType $type;
  public string $title;
  public bool $single_select;
  public bool $required;
  public bool $in_onboarding;

  /** @var OnboardingPromptOption[] */
  #[ArrayMapping(OnboardingPromptOption::class)]
  public array $options;
}
