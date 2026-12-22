<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Mapping\ArrayMapping;

final class ApplicationIdentities
{
  use ResultTrait;

  /** @var list<ApplicationIdentity> */
  #[ArrayMapping(ApplicationIdentity::class)]
  public array $identities;
}
