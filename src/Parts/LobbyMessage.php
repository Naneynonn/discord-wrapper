<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\MessageType;

final class LobbyMessage
{
  use ResultTrait;

  public string $id;
  public MessageType $type;
  public string $content;
  public string $lobby_id;
  public string $channel_id;
  public User $author;
  public ?LobbyMessageMember $lobby_member = null;

  /** @var array<string, string>|null */
  public ?array $metadata = null;

  /** @var array<string, string>|null */
  public ?array $moderation_metadata = null;

  public int $flags;
  public string $application_id;
}
