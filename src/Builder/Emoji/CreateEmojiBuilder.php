<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Emoji;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\ImageData;
use DiscordWrapper\Util\Image;

use InvalidArgumentException;

final class CreateEmojiBuilder
{
  use GetNew;

  private array $data = [];

  public function name(string $name): self
  {
    if (preg_match('/\A[A-Za-z0-9_]{2,32}\z/', $name) !== 1) {
      throw new InvalidArgumentException('Emoji name must contain 2–32 letters, digits or underscores');
    }

    $this->data['name'] = $name;
    return $this;
  }

  public function image(string $image, ?ImageData $type = null): self
  {
    if ($type !== null) {
      $data = $image;
      $image = Image::encode(data: $data, type: $type);
    } else {
      if (preg_match('/\Adata:image\/(?:jpeg|png|gif|webp|avif);base64,(.+)\z/s', $image, $match) !== 1) {
        throw new InvalidArgumentException('Invalid emoji image data URI');
      }

      $data = base64_decode($match[1], strict: true);
    }

    if ($data === false || $data === '' || strlen($data) > 256 * 1024) {
      throw new InvalidArgumentException('Emoji image must be non-empty and at most 256 KiB');
    }

    $this->data['image'] = $image;
    return $this;
  }

  public function roles(string ...$roleIds): self
  {
    $this->data['roles'] = array_values(array_unique($roleIds));
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['name'], $this->data['image'])) {
      throw new InvalidArgumentException('Emoji name and image are required');
    }

    return $this->data;
  }

  public function getForApplication(): array
  {
    if (array_key_exists('roles', $this->data)) {
      throw new InvalidArgumentException('Application emojis do not support role restrictions');
    }

    return $this->get();
  }
}
