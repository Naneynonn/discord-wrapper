<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final readonly class Authorization
{
  use ResultTrait;

  public function __construct(public Token $token, public User $user) {}
}
