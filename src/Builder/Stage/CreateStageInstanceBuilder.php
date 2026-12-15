<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Stage;

use DiscordWrapper\Builder\GetNew;

use InvalidArgumentException;

final class CreateStageInstanceBuilder
{
  use GetNew;
  use StageOptions;

  public function channelId(string $channel_id): self
  {
    if ($channel_id === '') {
      throw new InvalidArgumentException('Channel ID must not be empty');
    }

    $this->data['channel_id'] = $channel_id;
    return $this;
  }

  public function sendStartNotification(bool $send_start_notification = true): self
  {
    $this->data['send_start_notification'] = $send_start_notification;
    return $this;
  }

  public function guildScheduledEventId(string $guild_scheduled_event_id): self
  {
    if ($guild_scheduled_event_id === '') {
      throw new InvalidArgumentException('Guild scheduled event ID must not be empty');
    }

    $this->data['guild_scheduled_event_id'] = $guild_scheduled_event_id;
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['channel_id'], $this->data['topic'])) {
      throw new InvalidArgumentException('Stage channel ID and topic are required');
    }

    return $this->data;
  }
}
