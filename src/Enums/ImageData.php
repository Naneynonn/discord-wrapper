<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum ImageData: string
{
  case JPG = 'image/jpeg';
  case PNG = 'image/png';
  case GIF = 'image/gif';
  case WEBP = 'image/webp';
  case AVIF = 'image/avif';
}
