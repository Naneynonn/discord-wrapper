<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\{AutoModerationRuleEventType, AutoModerationRuleTriggerType};
use DiscordWrapper\Mapping\ArrayMapping;

final class AutoModerationRule
{
  use ResultTrait;

  public string $id;
  public string $guild_id;
  public string $name;
  public string $creator_id;
  public AutoModerationRuleEventType $event_type;
  public AutoModerationRuleTriggerType $trigger_type;
  public AutoModerationTriggerMetadata $trigger_metadata;
  public bool $enabled;

  /** @var AutoModerationAction[] */
  #[ArrayMapping(AutoModerationAction::class)]
  public array $actions;

  /** @var string[] */
  public array $exempt_roles;

  /** @var string[] */
  public array $exempt_channels;
}
