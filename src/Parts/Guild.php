<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\{VerificationLevel, MessageNotificationLevel, ExplicitContentFilterLevel, MfaLevel, PremiumTier, NsfwLevel, GuildFeature};
use DiscordWrapper\Mapping\ArrayMapping;

final class Guild
{
  use ResultTrait;

  public string $id;
  public string $name;
  public ?string $icon = null;
  public ?string $icon_hash = null;
  public ?string $splash = null;
  public ?string $discovery_splash = null;
  public ?bool $owner = null;
  public string $owner_id;
  public ?string $permissions = null;
  public ?string $region = null;
  public ?string $afk_channel_id;
  public int $afk_timeout;
  public ?bool $widget_enabled = null;
  public ?string $widget_channel_id = null;
  public VerificationLevel $verification_level;
  public MessageNotificationLevel $default_message_notifications;
  public ExplicitContentFilterLevel $explicit_content_filter;
  public MfaLevel $mfa_level;
  public ?string $application_id;
  public ?string $system_channel_id;
  public int $system_channel_flags;
  public ?string $rules_channel_id;
  public ?int $max_presences = null;
  public ?int $max_members = null;
  public ?string $vanity_url_code;
  public ?string $description;
  public ?string $banner;
  public PremiumTier $premium_tier;
  public ?int $premium_subscription_count = null;
  public string $preferred_locale;
  public ?string $public_updates_channel_id;
  public ?int $max_video_channel_users = null;
  public ?int $max_stage_video_channel_users = null;
  public ?int $approximate_member_count = null;
  public ?int $approximate_presence_count = null;
  public ?WelcomeScreen $welcome_screen = null;
  public NsfwLevel $nsfw_level;
  public bool $premium_progress_bar_enabled;
  public ?string $safety_alerts_channel_id;
  public ?IncidentsData $incidents_data = null;

  /** @var Role[] */
  #[ArrayMapping(Role::class)]
  public array $roles;

  /** @var Emoji[] */
  #[ArrayMapping(Emoji::class)]
  public array $emojis;

  /** @var list<GuildFeature|string> */
  #[ArrayMapping(GuildFeature::class, allowUnknown: true)]
  public array $features;

  /** @var Sticker[]|null */
  #[ArrayMapping(Sticker::class)]
  public ?array $stickers = null;
}
