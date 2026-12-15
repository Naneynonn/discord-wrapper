<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use InvalidArgumentException;

final class WelcomeChannelBuilder
{
  use GetNew;

  private array $data = [];

  public function channelId(string $channel_id): self
  {
    $this->data['channel_id'] = $channel_id;
    return $this;
  }

  public function description(string $description): self
  {
    $this->data['description'] = $description;
    return $this;
  }

  public function emojiId(?string $emoji_id): self
  {
    $this->data['emoji_id'] = $emoji_id;
    return $this;
  }

  public function emojiName(?string $emoji_name): self
  {
    $this->data['emoji_name'] = $emoji_name;
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['channel_id'], $this->data['description'])) {
      throw new InvalidArgumentException('Required parameters are missing');
    }

    return $this->data;
  }
}
