<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Channel;

use DiscordWrapper\Builder\GetNew;

final class ThreadFromMessageBuilder
{
  use GetNew;
  use ThreadOptions;

  public function get(): array
  {
    $this->requireName();
    return $this->data;
  }
}
