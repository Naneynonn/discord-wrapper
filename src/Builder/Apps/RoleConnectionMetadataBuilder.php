<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Apps;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\ApplicationRoleConnectionMetadataType;

use InvalidArgumentException;

final class RoleConnectionMetadataBuilder
{
  use GetNew;

  private array $data = [];

  /**
   * @param array<string, string> $name_localizations
   * @param array<string, string> $description_localizations
   */
  public function add(
    ApplicationRoleConnectionMetadataType $type,
    string $key,
    string $name,
    string $description,
    array $name_localizations = [],
    array $description_localizations = []
  ): self {
    if (count($this->data) >= 5 || array_any($this->data, static fn(array $record): bool => $record['key'] === $key)) {
      throw new InvalidArgumentException('Expected at most 5 metadata records with unique keys');
    }

    if (preg_match('/\A[a-z0-9_]{1,50}\z/', $key) !== 1) {
      throw new InvalidArgumentException('Invalid metadata key');
    }

    self::validateText($name, 100);
    self::validateText($description, 200);

    $record = [
      'type' => $type->value,
      'key' => $key,
      'name' => $name,
      'description' => $description
    ];

    if ($name_localizations !== []) {
      self::validateLocalizations($name_localizations, 100);
      $record['name_localizations'] = (object) $name_localizations;
    }

    if ($description_localizations !== []) {
      self::validateLocalizations($description_localizations, 200);
      $record['description_localizations'] = (object) $description_localizations;
    }

    $this->data[] = $record;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }

  private static function validateText(string $text, int $max): void
  {
    if (preg_match('/\A.{1,' . $max . '}\z/us', $text) !== 1) {
      throw new InvalidArgumentException("Metadata text must contain 1 to {$max} characters");
    }
  }

  private static function validateLocalizations(array $localizations, int $max): void
  {
    foreach ($localizations as $locale => $text) {
      if (!is_string($locale) || !is_string($text)) {
        throw new InvalidArgumentException('Invalid metadata localization');
      }

      self::validateText($text, $max);
    }
  }
}
