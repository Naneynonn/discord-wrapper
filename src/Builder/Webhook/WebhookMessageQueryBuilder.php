<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Webhook;

use DiscordWrapper\Builder\GetNew;

final class WebhookMessageQueryBuilder
{
  use GetNew;

  private array $data = [];

  public function threadId(string $thread_id): self
  {
    $this->data['thread_id'] = $thread_id;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
