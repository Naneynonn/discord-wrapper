<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Mapping\ArrayMapping;

final class GuildMessageSearch
{
  use ResultTrait;

  public ?bool $doing_deep_historical_index = null;
  public ?int $documents_indexed = null;
  public ?int $total_results = null;
  public ?string $message = null;
  public ?int $code = null;
  public int|float|null $retry_after = null;

  /** @var list<list<Message>>|null */
  #[ArrayMapping(Message::class, depth: 2)]
  public ?array $messages = null;

  /** @var Thread[]|null */
  #[ArrayMapping(Thread::class)]
  public ?array $threads = null;

  /** @var ThreadMember[]|null */
  #[ArrayMapping(ThreadMember::class)]
  public ?array $members = null;

  public function isIndexReady(): bool
  {
    return $this->code === null && $this->total_results !== null;
  }
}
