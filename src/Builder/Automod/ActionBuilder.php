<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Automod;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\ActionType;

use InvalidArgumentException;

final class ActionBuilder
{
  use GetNew;

  private array $data = [];

  public function blockMessage(?string $customMessage = null): self
  {
    if ($customMessage !== null && preg_match('/\A.{0,150}\z/us', $customMessage) !== 1) {
      throw new InvalidArgumentException('Custom message must not exceed 150 characters');
    }

    return $this->set(ActionType::BLOCK_MESSAGE, $customMessage === null ? [] : ['custom_message' => $customMessage]);
  }

  public function sendAlertMessage(string $channelId): self
  {
    return $this->set(ActionType::SEND_ALERT_MESSAGE, ['channel_id' => $channelId]);
  }

  public function timeout(int $durationSeconds): self
  {
    if ($durationSeconds < 1 || $durationSeconds > 2419200) {
      throw new InvalidArgumentException('Timeout must be between 1 and 2419200 seconds');
    }

    return $this->set(ActionType::TIMEOUT, ['duration_seconds' => $durationSeconds]);
  }

  public function blockMemberInteraction(): self
  {
    return $this->set(ActionType::BLOCK_MEMBER_INTERACTION);
  }

  public function get(): array
  {
    if ($this->data === []) {
      throw new InvalidArgumentException('Action type must be selected');
    }

    return $this->data;
  }

  private function set(ActionType $type, array $metadata = []): self
  {
    $this->data = ['type' => $type->value];

    if ($metadata !== []) {
      $this->data['metadata'] = $metadata;
    }

    return $this;
  }
}
