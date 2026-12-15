<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\ComponentType;
use DiscordWrapper\Enums\ButtonStyle;
use DiscordWrapper\Enums\SeparatorSpacing;
use DiscordWrapper\Enums\ChannelType;
use DiscordWrapper\Mapping\ArrayMapping;

final class Component
{
  public ComponentType $type;
  public ?int $id = null;
  public ?ButtonStyle $style = null;
  public ?string $label = null;
  public ?string $custom_id = null;
  public ?string $url = null;
  public ?string $sku_id = null;
  public ?bool $disabled = null;
  public ?PartialEmoji $emoji = null;
  public ?string $placeholder = null;
  public ?int $min_values = null;
  public ?int $max_values = null;
  public ?bool $required = null;
  public ?string $content = null;
  public ?Component $accessory = null;
  public ?UnfurledMediaItem $media = null;
  public ?string $description = null;
  public ?bool $spoiler = null;
  public ?UnfurledMediaItem $file = null;
  public ?string $name = null;
  public ?int $size = null;
  public ?bool $divider = null;
  public ?SeparatorSpacing $spacing = null;
  public ?int $accent_color = null;
  public ?Component $component = null;

  /** @var Component[]|null */
  #[ArrayMapping(Component::class)]
  public ?array $components = null;

  /** @var SelectOption[]|null */
  #[ArrayMapping(SelectOption::class)]
  public ?array $options = null;

  /** @var SelectDefaultValue[]|null */
  #[ArrayMapping(SelectDefaultValue::class)]
  public ?array $default_values = null;

  /** @var ChannelType[]|null */
  #[ArrayMapping(ChannelType::class)]
  public ?array $channel_types = null;

  /** @var MediaGalleryItem[]|null */
  #[ArrayMapping(MediaGalleryItem::class)]
  public ?array $items = null;
}
