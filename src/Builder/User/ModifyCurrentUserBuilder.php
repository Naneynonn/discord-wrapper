<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\User;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\ImageData;
use DiscordWrapper\Util\Image;

use InvalidArgumentException;

final class ModifyCurrentUserBuilder
{
  use GetNew;

  private array $data = [];

  public function username(string $username): self
  {
    $username = trim($username);

    if (preg_match('/\A.{2,32}\z/us', $username) !== 1
      || preg_match('/[@#:]|```|discord/i', $username) === 1
      || in_array(strtolower($username), ['everyone', 'here'], true)
    ) {
      throw new InvalidArgumentException('Invalid username');
    }

    $this->data['username'] = $username;
    return $this;
  }

  public function avatar(?string $image, ?ImageData $type = null): self
  {
    $this->data['avatar'] = self::image($image, $type);
    return $this;
  }

  public function banner(?string $image, ?ImageData $type = null): self
  {
    $this->data['banner'] = self::image($image, $type);
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }

  private static function image(?string $image, ?ImageData $type): ?string
  {
    if ($image === null) {
      return null;
    }

    if ($type !== null && $image !== '') {
      return Image::encode(data: $image, type: $type);
    }

    if (preg_match('/\Adata:image\/(?:jpeg|png|gif|webp|avif);base64,(.+)\z/s', $image, $match) !== 1) {
      throw new InvalidArgumentException('Invalid image data URI');
    }

    $data = base64_decode($match[1], strict: true);

    if ($data === false || $data === '') {
      throw new InvalidArgumentException('Invalid image data URI');
    }

    return $image;
  }
}
