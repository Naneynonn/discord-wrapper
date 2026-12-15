<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Channel;

use DiscordWrapper\Builder\GetNew;
use InvalidArgumentException;

final class ForumTagBuilder
{
  use GetNew;

  private array $data = [];

  public function id(string $id): self
  {
    $this->data['id'] = $id;
    return $this;
  }

  public function name(string $name): self
  {
    if (preg_match('/\A.{0,20}\z/us', $name) !== 1) {
      throw new InvalidArgumentException('Invalid name length');
    }

    $this->data['name'] = $name;
    return $this;
  }

  public function moderated(bool $moderated = true): self
  {
    $this->data['moderated'] = $moderated;
    return $this;
  }

  public function emoji(?string $emoji_id = null, ?string $emoji_name = null): self
  {
    if ($emoji_id !== null && $emoji_name !== null) {
      throw new InvalidArgumentException('Only one emoji can be specified');
    }

    $this->data['emoji_id'] = $emoji_id;
    $this->data['emoji_name'] = $emoji_name;
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['name'])) {
      throw new InvalidArgumentException('Tag name is required');
    }

    return $this->data;
  }
}
