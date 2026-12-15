<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Stage;

use DiscordWrapper\Builder\GetNew;

final class ModifyStageInstanceBuilder
{
  use GetNew;
  use StageOptions;

  public function get(): array
  {
    return $this->data;
  }
}
