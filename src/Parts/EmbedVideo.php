<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class EmbedVideo
{
  public ?string $url = null;
  public ?string $proxy_url = null;
  public ?int $height = null;
  public ?int $width = null;
  public ?string $content_type = null;
  public ?string $placeholder = null;
  public ?int $placeholder_version = null;
  public ?string $description = null;
  public ?int $flags = null;
}
