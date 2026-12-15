<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\MessageSearchSortMode;
use DiscordWrapper\Enums\MessageSearchSortOrder;
use InvalidArgumentException;

final class MessageSearchBuilder
{
  use GetNew;

  private array $data = [];

  public function limit(int $limit): self
  {
    if ($limit < 1 || $limit > 25) {
      throw new InvalidArgumentException('Invalid limit');
    }

    $this->data['limit'] = $limit;
    return $this;
  }

  public function offset(int $offset): self
  {
    if ($offset < 0 || $offset > 9975) {
      throw new InvalidArgumentException('Invalid offset');
    }

    $this->data['offset'] = $offset;
    return $this;
  }

  public function maxId(string $max_id): self
  {
    $this->data['max_id'] = $max_id;
    return $this;
  }

  public function minId(string $min_id): self
  {
    $this->data['min_id'] = $min_id;
    return $this;
  }

  public function slop(int $slop): self
  {
    if ($slop < 0 || $slop > 100) {
      throw new InvalidArgumentException('Invalid slop');
    }

    $this->data['slop'] = $slop;
    return $this;
  }

  public function content(string $content): self
  {
    if (preg_match('/\A.{0,1024}\z/us', $content) !== 1) {
      throw new InvalidArgumentException('Invalid content');
    }

    $this->data['content'] = $content;
    return $this;
  }

  public function contents(string ...$contents): self
  {
    if (count($contents) > 100) {
      throw new InvalidArgumentException('Too many contents');
    }

    $this->data['contents'] = array_values(array_unique($contents));
    return $this;
  }

  public function channelIds(string ...$channel_id): self
  {
    if (count($channel_id) > 500) {
      throw new InvalidArgumentException('Too many channel_id');
    }

    $this->data['channel_id'] = array_values(array_unique($channel_id));
    return $this;
  }

  public function authorIds(string ...$author_id): self
  {
    if (count($author_id) > 100) {
      throw new InvalidArgumentException('Too many author_id');
    }

    $this->data['author_id'] = array_values(array_unique($author_id));
    return $this;
  }

  public function mentions(string ...$mentions): self
  {
    if (count($mentions) > 100) {
      throw new InvalidArgumentException('Too many mentions');
    }

    $this->data['mentions'] = array_values(array_unique($mentions));
    return $this;
  }

  public function mentionsRoleIds(string ...$mentions_role_id): self
  {
    if (count($mentions_role_id) > 100) {
      throw new InvalidArgumentException('Too many mentions_role_id');
    }

    $this->data['mentions_role_id'] = array_values(array_unique($mentions_role_id));
    return $this;
  }

  public function repliedToUserIds(string ...$replied_to_user_id): self
  {
    if (count($replied_to_user_id) > 100) {
      throw new InvalidArgumentException('Too many replied_to_user_id');
    }

    $this->data['replied_to_user_id'] = array_values(array_unique($replied_to_user_id));
    return $this;
  }

  public function repliedToMessageIds(string ...$replied_to_message_id): self
  {
    if (count($replied_to_message_id) > 100) {
      throw new InvalidArgumentException('Too many replied_to_message_id');
    }

    $this->data['replied_to_message_id'] = array_values(array_unique($replied_to_message_id));
    return $this;
  }

  public function embedProviders(string ...$embed_provider): self
  {
    if (count($embed_provider) > 100) {
      throw new InvalidArgumentException('Too many embed_provider');
    }

    $this->data['embed_provider'] = array_values(array_unique($embed_provider));
    return $this;
  }

  public function linkHostnames(string ...$link_hostname): self
  {
    if (count($link_hostname) > 100) {
      throw new InvalidArgumentException('Too many link_hostname');
    }

    $this->data['link_hostname'] = array_values(array_unique($link_hostname));
    return $this;
  }

  public function attachmentFilenames(string ...$attachment_filename): self
  {
    if (count($attachment_filename) > 100) {
      throw new InvalidArgumentException('Too many attachment_filename');
    }

    $this->data['attachment_filename'] = array_values(array_unique($attachment_filename));
    return $this;
  }

  public function attachmentExtensions(string ...$attachment_extension): self
  {
    if (count($attachment_extension) > 100) {
      throw new InvalidArgumentException('Too many attachment_extension');
    }

    $this->data['attachment_extension'] = array_values(array_unique($attachment_extension));
    return $this;
  }

  public function authorType(string ...$values): self
  {
    if (array_any($values, static fn(string $value): bool => !in_array(str_starts_with($value, '-') ? substr($value, 1) : $value, ['user', 'bot', 'webhook'], true))) {
      throw new InvalidArgumentException('Invalid author_type');
    }
    $this->data['author_type'] = array_values(array_unique($values));
    return $this;
  }

  public function has(string ...$values): self
  {
    if (array_any($values, static fn(string $value): bool => !in_array(str_starts_with($value, '-') ? substr($value, 1) : $value, ['image', 'sound', 'video', 'file', 'sticker', 'embed', 'link', 'poll', 'snapshot'], true))) {
      throw new InvalidArgumentException('Invalid has');
    }
    $this->data['has'] = array_values(array_unique($values));
    return $this;
  }

  public function embedType(string ...$values): self
  {
    if (array_any($values, static fn(string $value): bool => !in_array($value, ['image', 'video', 'gif', 'sound', 'article'], true))) {
      throw new InvalidArgumentException('Invalid embed_type');
    }
    $this->data['embed_type'] = array_values(array_unique($values));
    return $this;
  }

  public function mentionEveryone(bool $mention_everyone = true): self
  {
    $this->data['mention_everyone'] = $mention_everyone;
    return $this;
  }

  public function pinned(bool $pinned = true): self
  {
    $this->data['pinned'] = $pinned;
    return $this;
  }

  public function commandId(string $command_id): self
  {
    $this->data['command_id'] = $command_id;
    return $this;
  }

  public function commandName(string $command_name): self
  {
    if (preg_match('/\A.{1,32}\z/us', $command_name) !== 1) {
      throw new InvalidArgumentException('Invalid command_name');
    }

    $this->data['command_name'] = $command_name;
    return $this;
  }

  public function sortBy(MessageSearchSortMode $sort_by): self
  {
    $this->data['sort_by'] = $sort_by->value;
    return $this;
  }

  public function sortOrder(MessageSearchSortOrder $sort_order): self
  {
    $this->data['sort_order'] = $sort_order->value;
    return $this;
  }

  public function includeNsfw(bool $include_nsfw = true): self
  {
    $this->data['include_nsfw'] = $include_nsfw;
    return $this;
  }

  public function get(): array
  {
    if (isset($this->data['command_id']) !== isset($this->data['command_name'])) {
      throw new InvalidArgumentException('command_id and command_name must be provided together');
    }

    return $this->data;
  }
}
