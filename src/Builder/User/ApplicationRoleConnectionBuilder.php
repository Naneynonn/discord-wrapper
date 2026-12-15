<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\User;

use DiscordWrapper\Builder\GetNew;

use InvalidArgumentException;

final class ApplicationRoleConnectionBuilder
{
  use GetNew;

  private array $data = [];

  public function platformName(string $name): self
  {
    self::validateText($name, 50);
    $this->data['platform_name'] = $name;
    return $this;
  }

  public function platformUsername(string $username): self
  {
    self::validateText($username, 100);
    $this->data['platform_username'] = $username;
    return $this;
  }

  public function metadata(array $metadata): self
  {
    foreach ($metadata as $key => $value) {
      self::validateMetadata($key, $value);
    }

    $this->data['metadata'] = $metadata;
    return $this;
  }

  public function addMetadata(string $key, string $value): self
  {
    self::validateMetadata($key, $value);
    $this->data['metadata'][$key] = $value;
    return $this;
  }

  public function get(): array
  {
    $data = $this->data;

    if (isset($data['metadata'])) {
      $data['metadata'] = (object) $data['metadata'];
    }

    return $data;
  }

  private static function validateMetadata(int|string $key, mixed $value): void
  {
    if (preg_match('/\A[a-z0-9_]{1,50}\z/', (string) $key) !== 1 || !is_string($value)) {
      throw new InvalidArgumentException('Expected a metadata key and a string value');
    }

    self::validateText($value, 100);
  }

  private static function validateText(string $text, int $max): void
  {
    if (preg_match('/\A.{0,' . $max . '}\z/us', $text) !== 1) {
      throw new InvalidArgumentException("Expected valid UTF-8 text of at most {$max} characters");
    }
  }
}
