<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class Emoji
{
  use ResultTrait;

  public ?string $id;
  public ?string $name;
  /** @var list<string>|null */
  public ?array $roles = null;
  public ?User $user = null;
  public ?bool $require_colons = null;
  public ?bool $managed = null;
  public ?bool $animated = null;
  public ?bool $available = null;
}
