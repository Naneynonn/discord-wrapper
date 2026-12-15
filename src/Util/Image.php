<?php

declare(strict_types=1);

namespace DiscordWrapper\Util;

use DiscordWrapper\Enums\ImageData;

final class Image
{
  public static function encode(string $data, ImageData $type): string
  {
    return 'data:' . $type->value . ';base64,' . base64_encode($data);
  }
}
