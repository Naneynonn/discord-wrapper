<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\StickerFormatType;

final class StickerItem
{
  public string $id;
  public string $name;
  public StickerFormatType $format_type;
}
