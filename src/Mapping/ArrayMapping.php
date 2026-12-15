<?php

declare(strict_types=1);

namespace DiscordWrapper\Mapping;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
final readonly class ArrayMapping
{
  /** @param class-string $type */
  public function __construct(public string $type, public bool $allowUnknown = false, public int $depth = 1) {}
}
