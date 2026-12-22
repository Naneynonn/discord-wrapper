<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\{StickerType, StickerFormatType};

final class Sticker
{
  use ResultTrait;

  public string $id;
  public ?string $pack_id = null;
  public string $name;
  public ?string $description;
  public string $tags;
  public StickerType $type;
  public StickerFormatType $format_type;
  public ?bool $available = null;
  public ?string $guild_id = null;
  public ?User $user = null;
  public ?int $sort_value = null;
}
