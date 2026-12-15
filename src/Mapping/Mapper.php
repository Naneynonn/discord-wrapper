<?php

declare(strict_types=1);

namespace DiscordWrapper\Mapping;

use BackedEnum;
use Carbon\Carbon;
use ReflectionClass;
use ReflectionNamedType;
use ReflectionProperty;
use UnexpectedValueException;

final class Mapper
{
  private static array $properties = [];

  /**
   * @template T of object
   * @param class-string<T> $part
   * @return T
   */
  public static function map(array $data, string $part): object
  {
    if (array_is_list($data) && $data !== []) {
      throw new UnexpectedValueException("Expected an object for {$part}");
    }

    $object = new $part();

    foreach (self::properties(part: $part) as $name => [$property, $type, $mapping]) {
      if (!array_key_exists($name, $data)) {
        if (!$property->isInitialized($object)) {
          throw new UnexpectedValueException("Missing field {$part}::{$name}");
        }

        continue;
      }

      $value = $data[$name];

      // Direct assignment respects strict_types; ReflectionProperty::setValue() does not.
      $object->{$name} = self::value(value: $value, type: $type, mapping: $mapping);
    }

    return $object;
  }

  /**
   * @template T of object
   * @param class-string<T> $part
   * @return list<T>
   */
  public static function mapArray(array $data, string $part): array
  {
    if (!array_is_list($data)) {
      throw new UnexpectedValueException("Expected a list of {$part}");
    }

    return array_map(static fn(array $item): object => self::map(data: $item, part: $part), $data);
  }

  private static function properties(string $part): array
  {
    if (isset(self::$properties[$part])) {
      return self::$properties[$part];
    }

    $properties = [];

    foreach ((new ReflectionClass($part))->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
      if ($property->isStatic() || $property->isVirtual() || $property->isReadOnly()) {
        continue;
      }

      $properties[$property->getName()] = [
        $property,
        $property->getType(),
        ($property->getAttributes(ArrayMapping::class)[0] ?? null)?->newInstance()
      ];
    }

    return self::$properties[$part] = $properties;
  }

  private static function value(mixed $value, mixed $type, ?ArrayMapping $mapping): mixed
  {
    if ($value === null) {
      return null;
    }

    if ($mapping !== null) {
      if (!is_array($value)) {
        throw new UnexpectedValueException('Expected an array for ArrayMapping');
      }

      return self::mapNestedArray(data: $value, mapping: $mapping, depth: $mapping->depth);
    }

    if (!$type instanceof ReflectionNamedType || $type->isBuiltin()) {
      return $value;
    }

    return self::convert(value: $value, type: $type->getName());
  }

  private static function mapNestedArray(array $data, ArrayMapping $mapping, int $depth): array
  {
    if ($depth < 1) {
      throw new UnexpectedValueException('ArrayMapping depth must be positive');
    }

    return $depth === 1
      ? array_map(static fn(mixed $item): mixed => self::convert(value: $item, type: $mapping->type, allowUnknown: $mapping->allowUnknown), $data)
      : array_map(static fn(array $item): array => self::mapNestedArray(data: $item, mapping: $mapping, depth: $depth - 1), $data);
  }

  private static function convert(mixed $value, string $type, bool $allowUnknown = false): mixed
  {
    if ($type === Carbon::class) {
      return self::date(value: $value);
    }

    if (is_subclass_of($type, BackedEnum::class)) {
      return $allowUnknown ? ($type::tryFrom($value) ?? $value) : $type::from($value);
    }

    if (is_array($value)) {
      return self::map(data: $value, part: $type);
    }

    throw new UnexpectedValueException("Cannot map value to {$type}");
  }

  private static function date(mixed $value): Carbon
  {
    if (is_int($value)) {
      return Carbon::createFromTimestampUTC($value);
    }

    if (is_string($value) && trim($value) !== '') {
      return Carbon::parse($value, 'UTC');
    }

    throw new UnexpectedValueException('Expected a date string or Unix timestamp');
  }
}
