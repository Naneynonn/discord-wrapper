<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Mapping\ArrayMapping;

final class StickerPacks
{
  use ResultTrait;

  /** @var StickerPack[] */
  #[ArrayMapping(StickerPack::class)]
  public array $sticker_packs;
}
