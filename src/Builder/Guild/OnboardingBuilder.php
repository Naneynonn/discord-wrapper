<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\OnboardingMode;

final class OnboardingBuilder
{
  use GetNew;

  private array $data = [];

  public function prompts(OnboardingPromptBuilder ...$items): self
  {
    $this->data['prompts'] = array_values(array_map(static fn(OnboardingPromptBuilder $item): array => $item->get(), $items));
    return $this;
  }

  public function defaultChannelIds(string ...$default_channel_ids): self
  {
    $this->data['default_channel_ids'] = array_values(array_unique($default_channel_ids));
    return $this;
  }

  public function enabled(bool $enabled = true): self
  {
    $this->data['enabled'] = $enabled;
    return $this;
  }

  public function mode(OnboardingMode $mode): self
  {
    $this->data['mode'] = $mode->value;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
