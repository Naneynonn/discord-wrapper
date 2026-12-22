<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class PruneCount
{
  use ResultTrait;

  public ?int $pruned;
}
