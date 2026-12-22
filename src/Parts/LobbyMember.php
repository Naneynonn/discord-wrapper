<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class LobbyMember
{
  use ResultTrait;

  public string $id;

  /** @var array<string, string>|null */
  public ?array $metadata = null;

  public ?int $flags = null;
  public ?string $additional_name = null;
}
