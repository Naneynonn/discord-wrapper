<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder;

trait GetNew
{
  public static function new(): static
  {
    return new static();
  }
}
