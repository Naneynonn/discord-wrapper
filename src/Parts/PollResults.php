<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Mapping\ArrayMapping;

final class PollResults
{
  public bool $is_finalized;

  /** @var PollAnswerCount[] */
  #[ArrayMapping(PollAnswerCount::class)]
  public array $answer_counts;
}
