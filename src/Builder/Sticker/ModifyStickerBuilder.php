<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Sticker;

use DiscordWrapper\Builder\GetNew;

use InvalidArgumentException;

final class ModifyStickerBuilder
{
  use GetNew;
  use StickerOptions;

  public function description(?string $description): self
  {
    if ($description !== null && preg_match('/\A.{2,100}\z/us', $description) !== 1) {
      throw new InvalidArgumentException('Sticker description must be null or contain 2–100 characters');
    }

    $this->data['description'] = $description;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
