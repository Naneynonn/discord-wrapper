<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\ApplicationRoleConnectionMetadataType;

final class ApplicationRoleConnectionMetadata
{
  public ApplicationRoleConnectionMetadataType $type;
  public string $key;
  public string $name;
  /** @var array<string, string>|null */
  public ?array $name_localizations = null;
  public string $description;
  /** @var array<string, string>|null */
  public ?array $description_localizations = null;
}
