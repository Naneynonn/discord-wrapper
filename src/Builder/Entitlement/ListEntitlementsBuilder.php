<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Entitlement;

use DiscordWrapper\Builder\GetNew;

use InvalidArgumentException;

final class ListEntitlementsBuilder
{
  use GetNew;

  private array $data = [];

  public function userId(string $user_id): self
  {
    $this->data['user_id'] = $user_id;
    return $this;
  }

  public function skuIds(string ...$sku_ids): self
  {
    if ($sku_ids === []) {
      unset($this->data['sku_ids']);
    } else {
      $this->data['sku_ids'] = implode(',', array_unique($sku_ids));
    }

    return $this;
  }

  public function before(string $before): self
  {
    $this->data['before'] = $before;
    return $this;
  }

  public function after(string $after): self
  {
    $this->data['after'] = $after;
    return $this;
  }

  public function limit(int $limit): self
  {
    if ($limit < 1 || $limit > 100) {
      throw new InvalidArgumentException('Expected a limit between 1 and 100');
    }

    $this->data['limit'] = $limit;
    return $this;
  }

  public function guildId(string $guild_id): self
  {
    $this->data['guild_id'] = $guild_id;
    return $this;
  }

  public function excludeEnded(bool $exclude_ended = true): self
  {
    $this->data['exclude_ended'] = $exclude_ended;
    return $this;
  }

  public function excludeDeleted(bool $exclude_deleted = true): self
  {
    $this->data['exclude_deleted'] = $exclude_deleted;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
