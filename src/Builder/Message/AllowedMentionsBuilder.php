<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Message;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\AllowedMentionType;

use InvalidArgumentException;

final class AllowedMentionsBuilder
{
  use GetNew;

  private array $data = ['parse' => []];

  public function parse(AllowedMentionType ...$types): self
  {
    $this->data['parse'] = array_values(array_unique(array_column($types, 'value')));
    return $this;
  }

  public function none(): self
  {
    $this->data = ['parse' => [], 'replied_user' => false];
    return $this;
  }

  public function users(string ...$users): self
  {
    if (count(array_unique($users)) > 100) {
      throw new InvalidArgumentException('At most 100 users are allowed');
    }

    $this->data['users'] = array_values(array_unique($users));
    return $this;
  }

  public function roles(string ...$roles): self
  {
    if (count(array_unique($roles)) > 100) {
      throw new InvalidArgumentException('At most 100 roles are allowed');
    }

    $this->data['roles'] = array_values(array_unique($roles));
    return $this;
  }

  public function repliedUser(bool $replied_user = true): self
  {
    $this->data['replied_user'] = $replied_user;
    return $this;
  }

  public function get(): array
  {
    foreach (['users', 'roles'] as $type) {
      if (!empty($this->data[$type]) && in_array($type, $this->data['parse'], true)) {
        throw new InvalidArgumentException('Cannot parse all ' . $type . ' and specify individual IDs');
      }
    }

    return $this->data;
  }
}
