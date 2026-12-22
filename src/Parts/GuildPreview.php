<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\GuildFeature;
use DiscordWrapper\Mapping\ArrayMapping;

final class GuildPreview
{
  use ResultTrait;

  public string $id;
  public string $name;
  public ?string $icon;
  public ?string $splash;
  public ?string $discovery_splash;
  public int $approximate_member_count;
  public int $approximate_presence_count;
  public ?string $description;

  /** @var Emoji[] */
  #[ArrayMapping(Emoji::class)]
  public array $emojis;

  /** @var list<GuildFeature|string> */
  #[ArrayMapping(GuildFeature::class, allowUnknown: true)]
  public array $features;

  /** @var Sticker[] */
  #[ArrayMapping(Sticker::class)]
  public array $stickers;
}
