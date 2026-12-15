<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Channel;

use DiscordWrapper\Enums\ThreadAutoArchiveDuration;

use InvalidArgumentException;

trait ThreadOptions
{
  private array $data = [];

  public function name(string $name): static
  {
    if (preg_match('/\A.{1,100}\z/us', $name) !== 1) {
      throw new InvalidArgumentException('Invalid name length');
    }

    $this->data['name'] = $name;
    return $this;
  }

  public function autoArchiveDuration(ThreadAutoArchiveDuration $auto_archive_duration): static
  {
    $this->data['auto_archive_duration'] = $auto_archive_duration->value;
    return $this;
  }

  public function rateLimitPerUser(?int $rate_limit_per_user): static
  {
    if ($rate_limit_per_user !== null && ($rate_limit_per_user < 0 || $rate_limit_per_user > 21600)) {
      throw new InvalidArgumentException('Invalid rate_limit_per_user');
    }

    $this->data['rate_limit_per_user'] = $rate_limit_per_user;
    return $this;
  }

  private function requireName(): void
  {
    if (!isset($this->data['name'])) {
      throw new InvalidArgumentException('Thread name is required');
    }
  }
}
