<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use Carbon\Carbon;
use DiscordWrapper\Enums\ImageData;
use DiscordWrapper\Util\Image;
use DiscordWrapper\Enums\GuildScheduledEventPrivacyLevel;
use DiscordWrapper\Enums\GuildScheduledEventEntityType;
use DiscordWrapper\Enums\GuildScheduledEventStatus;
use InvalidArgumentException;

final class ScheduledEventBuilder
{
  use GetNew;

  private array $data = [];

  public function channelId(?string $channel_id): self
  {
    $this->data['channel_id'] = $channel_id;
    return $this;
  }

  public function name(string $name): self
  {
    if (preg_match('/\A.{1,100}\z/us', $name) !== 1) {
      throw new InvalidArgumentException('Invalid name');
    }

    $this->data['name'] = $name;
    return $this;
  }

  public function privacyLevel(GuildScheduledEventPrivacyLevel $privacy_level): self
  {
    $this->data['privacy_level'] = $privacy_level->value;
    return $this;
  }

  public function scheduledStartTime(Carbon $scheduled_start_time): self
  {
    $this->data['scheduled_start_time'] = $scheduled_start_time->toIso8601String();
    return $this;
  }

  public function scheduledEndTime(?Carbon $scheduled_end_time): self
  {
    $this->data['scheduled_end_time'] = $scheduled_end_time?->toIso8601String();
    return $this;
  }

  public function description(?string $description): self
  {
    if ($description !== null && preg_match('/\A.{1,1000}\z/us', $description) !== 1) {
      throw new InvalidArgumentException('Invalid description');
    }

    $this->data['description'] = $description;
    return $this;
  }

  public function entityType(GuildScheduledEventEntityType $entity_type): self
  {
    $this->data['entity_type'] = $entity_type->value;
    return $this;
  }

  public function status(GuildScheduledEventStatus $status): self
  {
    $this->data['status'] = $status->value;
    return $this;
  }

  public function image(?string $image, ?ImageData $type = null): self
  {
    $this->data['image'] = $image !== null && $type !== null ? Image::encode(data: $image, type: $type) : $image;
    return $this;
  }

  public function location(?string $location): self
  {
    if ($location !== null && preg_match('/\A.{1,100}\z/us', $location) !== 1) {
      throw new InvalidArgumentException('Invalid location');
    }

    $this->data['entity_metadata'] = $location === null ? null : ['location' => $location];
    return $this;
  }

  public function recurrenceRule(?RecurrenceRuleBuilder $rule): self
  {
    $this->data['recurrence_rule'] = $rule?->get();
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }

  public function getForCreate(): array
  {
    if (!isset($this->data['name'], $this->data['privacy_level'], $this->data['scheduled_start_time'], $this->data['entity_type'])) {
      throw new InvalidArgumentException('Required event parameters are missing');
    }
    if (isset($this->data['status'])) {
      throw new InvalidArgumentException('Status is not accepted when creating an event');
    }
    if ($this->data['entity_type'] === GuildScheduledEventEntityType::EXTERNAL->value) {
      if (isset($this->data['channel_id']) || !isset($this->data['entity_metadata']['location'], $this->data['scheduled_end_time'])) {
        throw new InvalidArgumentException('External events require location and end time, without a channel');
      }
    } elseif (!isset($this->data['channel_id']) || isset($this->data['entity_metadata'])) {
      throw new InvalidArgumentException('Voice and stage events require a channel without entity metadata');
    }
    return $this->data;
  }
}
