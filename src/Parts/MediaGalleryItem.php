<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class MediaGalleryItem
{
  public UnfurledMediaItem $media;
  public ?string $description = null;
  public ?bool $spoiler = null;
}
