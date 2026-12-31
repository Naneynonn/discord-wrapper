<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Parts\ResultTrait;

final readonly class DiscordError
{
  use ResultTrait;

  public function __construct(
    public int $status,
    public int $code,
    public string $message,
    public array $errors = [],
    private array $raw = [],
  ) {}

  public function toArray(): array
  {
    return $this->raw;
  }

  public function isUnauthorized(): bool
  {
    return $this->status === 401;
  }

  public function isForbidden(): bool
  {
    return $this->status === 403;
  }

  public function isRateLimited(): bool
  {
    return $this->status === 429;
  }
}
