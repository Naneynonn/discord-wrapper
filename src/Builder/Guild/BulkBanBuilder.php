<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use InvalidArgumentException;

final class BulkBanBuilder
{
  use GetNew;

  private array $data = [];

  public function userIds(string ...$user_ids): self
  {
    if (count($user_ids) > 200) {
      throw new InvalidArgumentException('Too many user_ids');
    }

    $this->data['user_ids'] = array_values(array_unique($user_ids));
    return $this;
  }

  public function deleteMessageSeconds(int $delete_message_seconds): self
  {
    if ($delete_message_seconds < 0 || $delete_message_seconds > 604800) {
      throw new InvalidArgumentException('Invalid delete_message_seconds');
    }

    $this->data['delete_message_seconds'] = $delete_message_seconds;
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['user_ids'])) {
      throw new InvalidArgumentException('Required parameters are missing');
    }

    if ($this->data['user_ids'] === []) {
      throw new InvalidArgumentException('At least one user is required');
    }

    return $this->data;
  }
}
