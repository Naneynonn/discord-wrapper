<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\BaseTheme;

final class SharedClientTheme
{
  public array $colors;
  public int $gradient_angle;
  public int $base_mix;
  public ?BaseTheme $base_theme = null;
}
