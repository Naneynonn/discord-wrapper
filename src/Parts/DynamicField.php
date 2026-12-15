<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\DynamicFieldType;
use DiscordWrapper\Mapping\Mapper;

use UnexpectedValueException;

final class DynamicField
{
  public DynamicFieldType $type;
  public string $name;

  public string|int|float|ProfileMedia $value {
    set(string|int|float|array|ProfileMedia $value) {
      $this->value = match ($this->type) {
        DynamicFieldType::STRING => is_string($value) ? $value : throw new UnexpectedValueException('Expected a string field'),
        DynamicFieldType::NUMBER => is_int($value) || is_float($value) ? $value : throw new UnexpectedValueException('Expected a numeric field'),
        DynamicFieldType::MEDIA => is_array($value)
          ? Mapper::map(data: $value, part: ProfileMedia::class)
          : ($value instanceof ProfileMedia ? $value : throw new UnexpectedValueException('Expected a media field'))
      };
    }
  }
}
