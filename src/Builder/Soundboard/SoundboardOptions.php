<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Soundboard;

use InvalidArgumentException;

trait SoundboardOptions
{
  private array $data = [];

  public function name(string $name): static
  {
    if (preg_match('/\A.{2,32}\z/us', $name) !== 1) {
      throw new InvalidArgumentException('Soundboard name must contain 2–32 characters');
    }

    $this->data['name'] = $name;
    return $this;
  }

  public function volume(?float $volume): static
  {
    if ($volume !== null && (!is_finite($volume) || $volume < 0 || $volume > 1)) {
      throw new InvalidArgumentException('Soundboard volume must be between 0 and 1');
    }

    $this->data['volume'] = $volume;
    return $this;
  }

  public function emojiId(?string $emoji_id): static
  {
    $this->data['emoji_id'] = $emoji_id;

    if ($emoji_id !== null) {
      $this->data['emoji_name'] = null;
    }

    return $this;
  }

  public function emojiName(?string $emoji_name): static
  {
    $this->data['emoji_name'] = $emoji_name;

    if ($emoji_name !== null) {
      $this->data['emoji_id'] = null;
    }

    return $this;
  }

  public function clearEmoji(): static
  {
    return $this->emojiId(null)->emojiName(null);
  }
}
