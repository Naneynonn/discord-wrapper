<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Mapping\ArrayMapping;

final class StickerPack
{
  use ResultTrait;

  public string $id;
  /** @var Sticker[] */
  #[ArrayMapping(Sticker::class)]
  public array $stickers;
  public string $name;
  public string $sku_id;
  public ?string $cover_sticker_id = null;
  public string $description;
  public ?string $banner_asset_id = null;
}
