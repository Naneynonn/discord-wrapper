<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class Thread extends Channel
{
  use ResultTrait;

  public ?Message $message = null;
}
