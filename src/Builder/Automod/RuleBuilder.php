<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Automod;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\ActionType;
use DiscordWrapper\Enums\AutoModerationRuleEventType;
use DiscordWrapper\Enums\AutoModerationRuleTriggerType;

use InvalidArgumentException;

final class RuleBuilder
{
  use GetNew;

  private array $data = [];
  private ?TriggerMetadataBuilder $metadata = null;

  public function name(string $name): self
  {
    $this->data['name'] = $name;
    return $this;
  }

  public function eventType(AutoModerationRuleEventType $type): self
  {
    $this->data['event_type'] = $type->value;
    return $this;
  }

  public function triggerType(AutoModerationRuleTriggerType $type): self
  {
    $this->data['trigger_type'] = $type->value;
    return $this;
  }

  public function triggerMetadata(TriggerMetadataBuilder $metadata): self
  {
    $this->metadata = clone $metadata;
    return $this;
  }

  public function actions(ActionBuilder ...$actions): self
  {
    $this->data['actions'] = array_values(array_map(static fn(ActionBuilder $action): array => $action->get(), $actions));
    return $this;
  }

  public function addAction(ActionBuilder $action): self
  {
    $this->data['actions'][] = $action->get();
    return $this;
  }

  public function enabled(bool $enabled = true): self
  {
    $this->data['enabled'] = $enabled;
    return $this;
  }

  public function exemptRoles(string ...$roleIds): self
  {
    $this->data['exempt_roles'] = self::ids($roleIds, 20);
    return $this;
  }

  public function exemptChannels(string ...$channelIds): self
  {
    $this->data['exempt_channels'] = self::ids($channelIds, 50);
    return $this;
  }

  public function get(): array
  {
    $data = $this->data;
    $type = isset($data['trigger_type']) ? AutoModerationRuleTriggerType::from($data['trigger_type']) : null;

    if ($this->metadata !== null) {
      $metadata = $this->metadata->get($type);
      $data['trigger_metadata'] = $metadata ?: new \stdClass();
    }

    if ($type !== null && !in_array($type, [AutoModerationRuleTriggerType::KEYWORD, AutoModerationRuleTriggerType::MENTION_SPAM], true)
      && array_any($data['actions'] ?? [], static fn(array $action): bool => $action['type'] === ActionType::TIMEOUT->value)) {
      throw new InvalidArgumentException('Timeout is only available for keyword and mention spam rules');
    }

    return $data;
  }

  public function getForCreate(): array
  {
    $data = $this->get();

    if (!isset($data['name'], $data['event_type'], $data['trigger_type']) || trim($data['name']) === '' || empty($data['actions'])) {
      throw new InvalidArgumentException('Name, event type, trigger type and actions are required');
    }

    return $data;
  }

  public function getForModify(): array
  {
    if (isset($this->data['trigger_type'])) {
      throw new InvalidArgumentException('The trigger type of an existing rule cannot be changed');
    }

    return $this->get();
  }

  private static function ids(array $ids, int $limit): array
  {
    $ids = array_values(array_unique($ids));

    if (count($ids) > $limit) {
      throw new InvalidArgumentException('Too many exempt IDs');
    }

    return $ids;
  }
}
