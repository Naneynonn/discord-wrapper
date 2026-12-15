<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\ImageData;
use DiscordWrapper\Util\Image;
use DiscordWrapper\Enums\Permission;
use InvalidArgumentException;

final class RoleBuilder
{
  use GetNew;

  private array $data = [];

  public function name(string $name): self
  {
    if (preg_match('/\A.{1,100}\z/us', $name) !== 1) {
      throw new InvalidArgumentException('Invalid name');
    }

    $this->data['name'] = $name;
    return $this;
  }

  public function permissions(Permission ...$values): self
  {
    $value = 0;
    foreach ($values as $item) {
      $value |= $item->value;
    }

    $this->data['permissions'] = (string) $value;
    return $this;
  }

  public function permissionBits(string $permissions): self
  {
    if (preg_match('/\A[0-9]+\z/', $permissions) !== 1) {
      throw new InvalidArgumentException('Invalid permissions');
    }

    $this->data['permissions'] = $permissions;
    return $this;
  }

  public function color(int $color): self
  {
    if ($color < 0 || $color > 16777215) {
      throw new InvalidArgumentException('Invalid color');
    }

    $this->data['color'] = $color;
    unset($this->data['colors']);
    return $this;
  }

  public function colors(int $primary_color, ?int $secondary_color = null, ?int $tertiary_color = null): self
  {
    if (array_any([$primary_color, $secondary_color, $tertiary_color], static fn(?int $color): bool => $color !== null && ($color < 0 || $color > 0xFFFFFF))) {
      throw new InvalidArgumentException('Invalid role color');
    }

    $this->data['colors'] = ['primary_color' => $primary_color, 'secondary_color' => $secondary_color, 'tertiary_color' => $tertiary_color];
    unset($this->data['color']);
    return $this;
  }

  public function hoist(bool $hoist = true): self
  {
    $this->data['hoist'] = $hoist;
    return $this;
  }

  public function icon(?string $image, ?ImageData $type = null): self
  {
    $this->data['icon'] = $image !== null && $type !== null ? Image::encode(data: $image, type: $type) : $image;
    return $this;
  }

  public function unicodeEmoji(?string $unicode_emoji): self
  {
    $this->data['unicode_emoji'] = $unicode_emoji;
    return $this;
  }

  public function mentionable(bool $mentionable = true): self
  {
    $this->data['mentionable'] = $mentionable;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
