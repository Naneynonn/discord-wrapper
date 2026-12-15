<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Mapping\ArrayMapping;

final class ProfileData
{
  public ?PrimaryProfileData $primary = null;

  /** @var list<DynamicField>|null */
  #[ArrayMapping(DynamicField::class)]
  public ?array $dynamic = null;
}
