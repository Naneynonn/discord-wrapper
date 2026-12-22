<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\{GuildBadgeType, GuildFeature, GuildVisibility, PremiumTier};
use DiscordWrapper\Mapping\ArrayMapping;

final class GuildProfile
{
  public ?string $id = null;
  public ?string $name = null;
  public ?string $icon_hash = null;
  public ?int $member_count = null;
  public ?int $online_count = null;
  public ?string $description = null;
  public ?string $brand_color_primary = null;
  public ?string $banner_hash = null; // Deprecated
  public ?string $tag = null;
  public ?int $badge = null;
  public ?string $badge_color_primary = null;
  public ?string $badge_color_secondary = null;
  public ?string $badge_hash = null;
  public ?int $visibility = null;
  public ?string $custom_banner_hash = null;
  public ?int $premium_subscription_count = null;
  public ?PremiumTier $premium_tier = null;

  /** @var list<string> */
  public array $game_application_ids = [];

  /** @var array<int|string, GuildGameActivity> */
  #[ArrayMapping(GuildGameActivity::class)]
  public array $game_activity = [];

  /** @var list<GuildTrait> */
  #[ArrayMapping(GuildTrait::class)]
  public array $traits = [];

  /** @var list<GuildFeature|string> */
  #[ArrayMapping(GuildFeature::class, allowUnknown: true)]
  public array $features = [];

  public ?GuildBadgeType $badge = null;
  public ?GuildVisibility $visibility = null;
}
