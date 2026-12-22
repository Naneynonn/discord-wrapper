<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Mapping\ArrayMapping;

final class AuditLog
{
  use ResultTrait;

  /** @var ApplicationCommand[] */
  #[ArrayMapping(ApplicationCommand::class)]
  public array $application_commands;

  /** @var AuditLogEntry[] */
  #[ArrayMapping(AuditLogEntry::class)]
  public array $audit_log_entries;

  /** @var AutoModerationRule[] */
  #[ArrayMapping(AutoModerationRule::class)]
  public array $auto_moderation_rules;

  /** @var GuildScheduledEvent[] */
  #[ArrayMapping(GuildScheduledEvent::class)]
  public array $guild_scheduled_events;

  /** @var PartialIntegration[] */
  #[ArrayMapping(PartialIntegration::class)]
  public array $integrations;

  /** @var Thread[] */
  #[ArrayMapping(Thread::class)]
  public array $threads;

  /** @var User[] */
  #[ArrayMapping(User::class)]
  public array $users;

  /** @var Webhook[] */
  #[ArrayMapping(Webhook::class)]
  public array $webhooks;
}
