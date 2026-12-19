<?php

declare(strict_types=1);

namespace DiscordWrapper\Util;

use DiscordWrapper\Enums\Scope;

final readonly class Scopes
{
  /** @var list<string> */
  private array $values;

  public function __construct(Scope ...$scopes)
  {
    $this->values = array_column($scopes, 'value');
  }

  public static function from(Scope ...$scopes): self
  {
    return new self(...$scopes);
  }

  /** @return list<string> */
  public function get(): array
  {
    return $this->values;
  }

  public function toString(): string
  {
    return implode(' ', $this->values);
  }
}
