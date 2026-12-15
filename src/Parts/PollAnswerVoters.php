<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Mapping\ArrayMapping;

final class PollAnswerVoters
{
  /** @var User[] */
  #[ArrayMapping(User::class)]
  public array $users;
}
