<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\AutoModerationKeywordPresetType;
use DiscordWrapper\Mapping\ArrayMapping;

final class AutoModerationTriggerMetadata
{
  public ?array $keyword_filter = null;
  public ?array $regex_patterns = null;
  public ?array $allow_list = null;
  public ?int $mention_total_limit = null;
  public ?bool $mention_raid_protection_enabled = null;

  /** @var AutoModerationKeywordPresetType[]|null */
  #[ArrayMapping(AutoModerationKeywordPresetType::class)]
  public ?array $presets = null;
}
