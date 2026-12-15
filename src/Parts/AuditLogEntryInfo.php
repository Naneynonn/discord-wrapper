<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class AuditLogEntryInfo
{
  public ?string $application_id = null;
  public ?string $auto_moderation_rule_name = null;
  public ?string $auto_moderation_rule_trigger_type = null;
  public ?string $channel_id = null;
  public ?string $count = null;
  public ?string $delete_member_days = null;
  public ?string $id = null;
  public ?string $members_removed = null;
  public ?string $message_id = null;
  public ?string $role_name = null;
  public ?string $type = null;
  public ?string $integration_type = null;
  public ?string $status = null;
}
