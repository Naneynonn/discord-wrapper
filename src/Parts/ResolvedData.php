<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Mapping\ArrayMapping;

final class ResolvedData
{
  /** @var array<string, User>|null */
  #[ArrayMapping(User::class)]
  public ?array $users = null;

  /** @var array<string, PartialGuildMember>|null */
  #[ArrayMapping(PartialGuildMember::class)]
  public ?array $members = null;

  /** @var array<string, Role>|null */
  #[ArrayMapping(Role::class)]
  public ?array $roles = null;

  /** @var array<string, Channel>|null */
  #[ArrayMapping(Channel::class)]
  public ?array $channels = null;

  /** @var array<string, PartialMessage>|null */
  #[ArrayMapping(PartialMessage::class)]
  public ?array $messages = null;

  /** @var array<string, Attachment>|null */
  #[ArrayMapping(Attachment::class)]
  public ?array $attachments = null;
}
