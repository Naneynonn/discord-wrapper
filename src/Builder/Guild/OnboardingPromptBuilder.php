<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\OnboardingPromptType;
use InvalidArgumentException;

final class OnboardingPromptBuilder
{
  use GetNew;

  private array $data = [];

  public function id(string $id): self
  {
    $this->data['id'] = $id;
    return $this;
  }

  public function type(OnboardingPromptType $type): self
  {
    $this->data['type'] = $type->value;
    return $this;
  }

  public function title(string $title): self
  {
    $this->data['title'] = $title;
    return $this;
  }

  public function options(OnboardingOptionBuilder ...$items): self
  {
    $this->data['options'] = array_values(array_map(static fn(OnboardingOptionBuilder $item): array => $item->get(), $items));
    return $this;
  }

  public function singleSelect(bool $single_select = true): self
  {
    $this->data['single_select'] = $single_select;
    return $this;
  }

  public function required(bool $required = true): self
  {
    $this->data['required'] = $required;
    return $this;
  }

  public function inOnboarding(bool $in_onboarding = true): self
  {
    $this->data['in_onboarding'] = $in_onboarding;
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['id'], $this->data['type'], $this->data['title'], $this->data['options'], $this->data['single_select'], $this->data['required'], $this->data['in_onboarding'])) {
      throw new InvalidArgumentException('Required parameters are missing');
    }

    return $this->data;
  }
}
