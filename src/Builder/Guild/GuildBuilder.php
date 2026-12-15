<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\ImageData;
use DiscordWrapper\Util\Image;
use DiscordWrapper\Enums\VerificationLevel;
use DiscordWrapper\Enums\MessageNotificationLevel;
use DiscordWrapper\Enums\ExplicitContentFilterLevel;
use DiscordWrapper\Enums\SystemChannelFlag;
use DiscordWrapper\Enums\GuildFeature;
use InvalidArgumentException;

final class GuildBuilder
{
  use GetNew;

  private array $data = [];

  public function name(string $name): self
  {
    if (preg_match('/\A.{2,100}\z/us', $name) !== 1) {
      throw new InvalidArgumentException('Invalid name');
    }

    $this->data['name'] = $name;
    return $this;
  }

  public function region(?string $region): self
  {
    $this->data['region'] = $region;
    return $this;
  }

  public function verificationLevel(?VerificationLevel $verification_level): self
  {
    $this->data['verification_level'] = $verification_level?->value;
    return $this;
  }

  public function defaultMessageNotifications(?MessageNotificationLevel $default_message_notifications): self
  {
    if ($default_message_notifications !== null && !in_array($default_message_notifications, [MessageNotificationLevel::ALL_MESSAGES, MessageNotificationLevel::ONLY_MENTIONS], true)) {
      throw new InvalidArgumentException('Invalid default_message_notifications');
    }

    $this->data['default_message_notifications'] = $default_message_notifications?->value;
    return $this;
  }

  public function explicitContentFilter(?ExplicitContentFilterLevel $explicit_content_filter): self
  {
    $this->data['explicit_content_filter'] = $explicit_content_filter?->value;
    return $this;
  }

  public function afkChannelId(?string $afk_channel_id): self
  {
    $this->data['afk_channel_id'] = $afk_channel_id;
    return $this;
  }

  public function afkTimeout(int $afk_timeout): self
  {
    if (!in_array($afk_timeout, [60, 300, 900, 1800, 3600], true)) {
      throw new InvalidArgumentException('Invalid afk_timeout');
    }

    $this->data['afk_timeout'] = $afk_timeout;
    return $this;
  }

  public function icon(?string $image, ?ImageData $type = null): self
  {
    $this->data['icon'] = $image !== null && $type !== null ? Image::encode(data: $image, type: $type) : $image;
    return $this;
  }

  public function splash(?string $image, ?ImageData $type = null): self
  {
    $this->data['splash'] = $image !== null && $type !== null ? Image::encode(data: $image, type: $type) : $image;
    return $this;
  }

  public function discoverySplash(?string $image, ?ImageData $type = null): self
  {
    $this->data['discovery_splash'] = $image !== null && $type !== null ? Image::encode(data: $image, type: $type) : $image;
    return $this;
  }

  public function banner(?string $image, ?ImageData $type = null): self
  {
    $this->data['banner'] = $image !== null && $type !== null ? Image::encode(data: $image, type: $type) : $image;
    return $this;
  }

  public function systemChannelId(?string $system_channel_id): self
  {
    $this->data['system_channel_id'] = $system_channel_id;
    return $this;
  }

  public function systemChannelFlags(SystemChannelFlag ...$values): self
  {
    $value = 0;
    foreach ($values as $item) {
      $value |= $item->value;
    }

    $this->data['system_channel_flags'] = $value;
    return $this;
  }

  public function rulesChannelId(?string $rules_channel_id): self
  {
    $this->data['rules_channel_id'] = $rules_channel_id;
    return $this;
  }

  public function publicUpdatesChannelId(?string $public_updates_channel_id): self
  {
    $this->data['public_updates_channel_id'] = $public_updates_channel_id;
    return $this;
  }

  public function preferredLocale(?string $preferred_locale): self
  {
    $this->data['preferred_locale'] = $preferred_locale;
    return $this;
  }

  public function features(GuildFeature ...$features): self
  {
    $this->data['features'] = array_values(array_unique(array_column($features, 'value')));
    return $this;
  }

  public function description(?string $description): self
  {
    if ($description !== null && preg_match('/\A.{0,300}\z/us', $description) !== 1) {
      throw new InvalidArgumentException('Invalid description');
    }

    $this->data['description'] = $description;
    return $this;
  }

  public function premiumProgressBarEnabled(bool $premium_progress_bar_enabled = true): self
  {
    $this->data['premium_progress_bar_enabled'] = $premium_progress_bar_enabled;
    return $this;
  }

  public function safetyAlertsChannelId(?string $safety_alerts_channel_id): self
  {
    $this->data['safety_alerts_channel_id'] = $safety_alerts_channel_id;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
