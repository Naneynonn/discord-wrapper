<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\DiscordWrapper;

abstract readonly class AbstractRest
{
  public function __construct(protected DiscordWrapper $api) {}
}
