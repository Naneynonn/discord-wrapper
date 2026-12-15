<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\InteractionType;

final class MessageInteractionMetadata
{
  public string $id;
  public InteractionType $type;
  public User $user;
  public array $authorizing_integration_owners;
  public ?string $original_response_message_id = null;
  public ?User $target_user = null;
  public ?string $target_message_id = null;
  public ?string $interacted_message_id = null;
  public ?MessageInteractionMetadata $triggering_interaction_metadata = null;
}
