<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Mapping\ArrayMapping;

final class ArchivedThreads
{
  use ResultTrait;

  /** @var Thread[] */
  #[ArrayMapping(Thread::class)]
  public array $threads;

  /** @var ThreadMember[] */
  #[ArrayMapping(ThreadMember::class)]
  public array $members;

  public bool $has_more;
}
