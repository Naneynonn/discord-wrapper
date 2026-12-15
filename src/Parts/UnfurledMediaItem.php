<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class UnfurledMediaItem
{
  public string $url;
  public ?string $proxy_url = null;
  public ?int $height = null;
  public ?int $width = null;
  public ?string $placeholder = null;
  public ?int $placeholder_version = null;
  public ?string $content_type = null;
  public ?int $flags = null;
  public ?ContentScanMetadata $content_scan_metadata = null;
  public ?string $attachment_id = null;
}
