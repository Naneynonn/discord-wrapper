<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use InvalidArgumentException;

final class OnboardingOptionBuilder
{
  use GetNew;

  private array $data = [];

  public function id(string $id): self
  {
    $this->data['id'] = $id;
    return $this;
  }

  public function title(string $title): self
  {
    $this->data['title'] = $title;
    return $this;
  }

  public function description(?string $description): self
  {
    $this->data['description'] = $description;
    return $this;
  }

  public function channelIds(string ...$channel_ids): self
  {
    $this->data['channel_ids'] = array_values(array_unique($channel_ids));
    return $this;
  }

  public function roleIds(string ...$role_ids): self
  {
    $this->data['role_ids'] = array_values(array_unique($role_ids));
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

  public function emojiAnimated(bool $emoji_animated = true): self
  {
    $this->data['emoji_animated'] = $emoji_animated;
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['id'], $this->data['title'], $this->data['channel_ids'], $this->data['role_ids'])) {
      throw new InvalidArgumentException('Required parameters are missing');
    }

    return $this->data;
  }
}
