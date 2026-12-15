<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Lobby;

use InvalidArgumentException;
use stdClass;

final class Metadata
{
  public static function map(?array $metadata, ?int $total = 1000, ?int $limit = null, ?int $key_limit = null, ?int $value_limit = null): ?stdClass
  {
    if ($metadata === null) {
      return null;
    }

    if ($limit !== null && count($metadata) > $limit) {
      throw new InvalidArgumentException('Too many metadata entries');
    }

    $length = 0;
    foreach ($metadata as $key => $value) {
      if (!is_string($value)) {
        throw new InvalidArgumentException('Metadata values must be strings');
      }

      $key_length = self::length((string) $key);
      $value_length = self::length($value);

      if (($key_limit !== null && $key_length > $key_limit) || ($value_limit !== null && $value_length > $value_limit)) {
        throw new InvalidArgumentException('Metadata key or value is too long');
      }

      $length += $key_length + $value_length;
    }

    if ($total !== null && $length > $total) {
      throw new InvalidArgumentException('Metadata exceeds total length limit');
    }

    return (object) $metadata;
  }

  private static function length(string $value): int
  {
    $length = preg_match_all('/./us', $value);

    if ($length === false) {
      throw new InvalidArgumentException('Invalid UTF-8 metadata');
    }

    return $length;
  }
}
