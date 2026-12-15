<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class ApplicationRoleConnection
{
  public ?string $platform_name = null;
  public ?string $platform_username = null;

  /** @var array<string, string>|null */
  public ?array $metadata = null;
}
