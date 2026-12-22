<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Parts\DiscordError;

trait ResultTrait
{
  public function isError(): bool
  {
    return $this instanceof DiscordError;
  }

  public function isSuccess(): bool
  {
    return !$this->isError();
  }
}
