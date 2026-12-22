<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Mapping\ArrayMapping;

final class Lobby
{
  use ResultTrait;

  public string $id;
  public string $application_id;

  /** @var array<string, string>|null */
  public ?array $metadata;

  /** @var LobbyMember[] */
  #[ArrayMapping(LobbyMember::class)]
  public array $members;

  public ?Channel $linked_channel = null;
  public ?int $flags = null;
}
