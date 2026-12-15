<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use InvalidArgumentException;

final class PruneBuilder
{
  use GetNew;

  private array $data = [];

  public function days(int $days): self
  {
    if ($days < 1 || $days > 30) {
      throw new InvalidArgumentException('Invalid days');
    }

    $this->data['days'] = $days;
    return $this;
  }

  public function includeRoles(string ...$include_roles): self
  {
    $this->data['include_roles'] = array_values(array_unique($include_roles));
    return $this;
  }

  public function computePruneCount(bool $compute_prune_count = true): self
  {
    $this->data['compute_prune_count'] = $compute_prune_count;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }

  public function getForCount(): array
  {
    $data = $this->data;
    unset($data['compute_prune_count']);
    if (isset($data['include_roles'])) {
      $data['include_roles'] = implode(',', $data['include_roles']);
    }
    return $data;
  }
}
