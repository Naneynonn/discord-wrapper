<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;
use DiscordWrapper\Enums\PollLayoutType;
use DiscordWrapper\Mapping\ArrayMapping;

final class Poll
{
  public PollMedia $question;
  public bool $allow_multiselect;
  public PollLayoutType $layout_type;
  public ?Carbon $expiry;
  public ?PollResults $results = null;

  /** @var PollAnswer[] */
  #[ArrayMapping(PollAnswer::class)]
  public array $answers;
}
