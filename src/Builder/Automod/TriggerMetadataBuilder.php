<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Automod;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\AutoModerationKeywordPresetType;
use DiscordWrapper\Enums\AutoModerationRuleTriggerType;

use InvalidArgumentException;

final class TriggerMetadataBuilder
{
  use GetNew;

  private array $data = [];

  public function keywordFilter(string ...$keywords): self
  {
    $this->data['keyword_filter'] = self::strings($keywords, 1000, 60);
    return $this;
  }

  public function regexPatterns(string ...$patterns): self
  {
    $this->data['regex_patterns'] = self::strings($patterns, 10, 260);
    return $this;
  }

  public function presets(AutoModerationKeywordPresetType ...$presets): self
  {
    $this->data['presets'] = array_values(array_unique(array_column($presets, 'value')));
    return $this;
  }

  public function allowList(string ...$keywords): self
  {
    $this->data['allow_list'] = self::strings($keywords, 1000, 60);
    return $this;
  }

  public function mentionTotalLimit(int $limit): self
  {
    if ($limit < 0 || $limit > 50) {
      throw new InvalidArgumentException('Mention limit must be between 0 and 50');
    }

    $this->data['mention_total_limit'] = $limit;
    return $this;
  }

  public function mentionRaidProtectionEnabled(bool $enabled): self
  {
    $this->data['mention_raid_protection_enabled'] = $enabled;
    return $this;
  }

  public function get(?AutoModerationRuleTriggerType $type = null): array
  {
    if ($type === null) {
      return $this->data;
    }

    $allowed = match ($type) {
      AutoModerationRuleTriggerType::KEYWORD, AutoModerationRuleTriggerType::MEMBER_PROFILE => ['keyword_filter', 'regex_patterns', 'allow_list'],
      AutoModerationRuleTriggerType::KEYWORD_PRESET => ['presets', 'allow_list'],
      AutoModerationRuleTriggerType::MENTION_SPAM => ['mention_total_limit', 'mention_raid_protection_enabled'],
      default => []
    };

    if (array_diff(array_keys($this->data), $allowed) !== []) {
      throw new InvalidArgumentException('Trigger metadata does not match the trigger type');
    }

    if ($type !== AutoModerationRuleTriggerType::KEYWORD_PRESET && count($this->data['allow_list'] ?? []) > 100) {
      throw new InvalidArgumentException('Allow list exceeds the limit for this trigger type');
    }

    return $this->data;
  }

  private static function strings(array $values, int $limit, int $length): array
  {
    if (count($values) > $limit || array_any($values, static fn(string $value): bool => preg_match('/\A.{1,' . $length . '}\z/us', $value) !== 1)) {
      throw new InvalidArgumentException('Invalid trigger metadata list size or string length');
    }

    return array_values($values);
  }
}
