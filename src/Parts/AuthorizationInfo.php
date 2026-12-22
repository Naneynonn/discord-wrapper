<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;

use DiscordWrapper\Enums\Scope;
use DiscordWrapper\Mapping\ArrayMapping;

final class AuthorizationInfo
{
  use ResultTrait;

  public PartialApplication $application;

  /** @var list<Scope|string> */
  #[ArrayMapping(type: Scope::class, allowUnknown: true)]
  public array $scopes;

  public Carbon $expires;
  public ?User $user = null;
}
