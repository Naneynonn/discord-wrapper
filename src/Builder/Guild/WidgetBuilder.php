<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;

final class WidgetBuilder
{
  use GetNew;

  private array $data = [];

  public function enabled(bool $enabled = true): self
  {
    $this->data['enabled'] = $enabled;
    return $this;
  }

  public function channelId(?string $channel_id): self
  {
    $this->data['channel_id'] = $channel_id;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
