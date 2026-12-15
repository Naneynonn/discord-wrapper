<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\MessageReferenceType;

final class MessageReference
{
  public MessageReferenceType $type = MessageReferenceType::DEFAULT;
  public ?string $message_id = null;
  public ?string $channel_id = null;
  public ?string $guild_id = null;
  public ?bool $fail_if_not_exists = null;
}
