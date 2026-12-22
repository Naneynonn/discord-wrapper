<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\OnboardingMode;
use DiscordWrapper\Mapping\ArrayMapping;

final class GuildOnboarding
{
  use ResultTrait;

  public string $guild_id;
  public bool $enabled;
  public OnboardingMode $mode;

  /** @var string[] */
  public array $default_channel_ids;

  /** @var OnboardingPrompt[] */
  #[ArrayMapping(OnboardingPrompt::class)]
  public array $prompts;
}
