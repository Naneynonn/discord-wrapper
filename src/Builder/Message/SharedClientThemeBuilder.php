<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Message;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\BaseTheme;

use InvalidArgumentException;

final class SharedClientThemeBuilder
{
  use GetNew;

  private array $data = [];

  public function colors(string ...$colors): self
  {
    if (count($colors) < 1 || count($colors) > 5 || array_any($colors, static fn(string $color): bool => preg_match('/\A#?[0-9a-fA-F]{6}\z/', $color) !== 1)) {
      throw new InvalidArgumentException('Invalid theme colors');
    }
    $this->data['colors'] = array_map(static fn(string $color): string => strtoupper(ltrim($color, '#')), $colors);
    return $this;
  }

  public function gradientAngle(int $gradient_angle): self
  {
    if ($gradient_angle < 0 || $gradient_angle > 360) {
      throw new InvalidArgumentException('Invalid gradient angle');
    }

    $this->data['gradient_angle'] = $gradient_angle;
    return $this;
  }

  public function baseMix(int $base_mix): self
  {
    if ($base_mix < 0 || $base_mix > 100) {
      throw new InvalidArgumentException('Invalid base mix');
    }

    $this->data['base_mix'] = $base_mix;
    return $this;
  }

  public function baseTheme(?BaseTheme $base_theme): self
  {
    $this->data['base_theme'] = $base_theme?->value;
    return $this;
  }


  public function get(): array
  {
    if (!isset($this->data['colors'], $this->data['gradient_angle'], $this->data['base_mix'])) {
      throw new InvalidArgumentException('Theme colors, gradient angle and base mix are required');
    }
    return $this->data;
  }
}
