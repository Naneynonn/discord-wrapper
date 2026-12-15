<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\{ConnectionType, ConnectionVisibility};
use DiscordWrapper\Mapping\ArrayMapping;

final class Connection
{
  public string $id;
  public string $name;
  public ConnectionType $type;
  public ?bool $revoked = null;
  public bool $verified;
  public bool $friend_sync;
  public bool $show_activity;
  public bool $two_way_link;
  public ConnectionVisibility $visibility;
  public ?ConnectionVisibility $metadata_visibility = null;

  /** @var ConnectionIntegration[]|null */
  #[ArrayMapping(ConnectionIntegration::class)]
  public ?array $integrations = null;

  /** @var array<string, mixed>|null */
  public ?array $metadata = null;
}
