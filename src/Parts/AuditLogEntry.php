<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\AuditLogEvents;
use DiscordWrapper\Mapping\ArrayMapping;

final class AuditLogEntry
{
  public ?string $target_id;
  public ?string $user_id;
  public string $id;
  public AuditLogEvents $action_type;
  public ?AuditLogEntryInfo $options = null;
  public ?string $reason = null;

  /** @var AuditLogChange[]|null */
  #[ArrayMapping(AuditLogChange::class)]
  public ?array $changes = null;
}
