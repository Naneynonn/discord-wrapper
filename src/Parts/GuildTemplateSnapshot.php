<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\{VerificationLevel, MessageNotificationLevel, ExplicitContentFilterLevel};
use DiscordWrapper\Mapping\ArrayMapping;

final class GuildTemplateSnapshot
{
  public string $name;
  public ?string $description = null;
  public ?string $region = null;
  public ?string $icon_hash = null;
  public ?VerificationLevel $verification_level = null;
  public ?MessageNotificationLevel $default_message_notifications = null;
  public ?ExplicitContentFilterLevel $explicit_content_filter = null;
  public ?string $preferred_locale = null;
  public ?int $afk_timeout = null;
  public int|string|null $afk_channel_id = null;
  public int|string|null $system_channel_id = null;
  public int|string|null $rules_channel_id = null;
  public int|string|null $public_updates_channel_id = null;
  public ?int $system_channel_flags = null;

  /** @var GuildTemplateRole[] */
  #[ArrayMapping(GuildTemplateRole::class)]
  public array $roles;

  /** @var GuildTemplateChannel[] */
  #[ArrayMapping(GuildTemplateChannel::class)]
  public array $channels;
}
