<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Sticker;

use InvalidArgumentException;

trait StickerOptions
{
  private array $data = [];

  public function name(string $name): static
  {
    if (preg_match('/\A.{2,30}\z/us', $name) !== 1) {
      throw new InvalidArgumentException('Sticker name must contain 2–30 characters');
    }

    $this->data['name'] = $name;
    return $this;
  }

  public function tags(string $tags): static
  {
    if (preg_match('/\A.{1,200}\z/us', $tags) !== 1) {
      throw new InvalidArgumentException('Sticker tags must contain 1–200 characters');
    }

    $this->data['tags'] = $tags;
    return $this;
  }
}
