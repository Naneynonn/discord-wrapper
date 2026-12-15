<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;

final class WelcomeScreenBuilder
{
  use GetNew;

  private array $data = [];

  public function enabled(?bool $enabled = true): self
  {
    $this->data['enabled'] = $enabled;
    return $this;
  }

  public function welcomeChannels(WelcomeChannelBuilder ...$items): self
  {
    $this->data['welcome_channels'] = array_values(array_map(static fn(WelcomeChannelBuilder $item): array => $item->get(), $items));
    return $this;
  }

  public function clearWelcomeChannels(): self
  {
    $this->data['welcome_channels'] = null;
    return $this;
  }

  public function description(?string $description): self
  {
    $this->data['description'] = $description;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
