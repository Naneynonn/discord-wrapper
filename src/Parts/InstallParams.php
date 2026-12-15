<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\Scope;
use DiscordWrapper\Mapping\ArrayMapping;

final class InstallParams
{
  /** @var list<Scope|string> */
  #[ArrayMapping(type: Scope::class, allowUnknown: true)]
  public array $scopes;
  public string $permissions;
}
