<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class VanityInvite
{
  use ResultTrait;

  public ?string $code;
  public int $uses;
}
