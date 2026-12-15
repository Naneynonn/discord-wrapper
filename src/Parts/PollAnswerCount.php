<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class PollAnswerCount
{
  public int $id;
  public int $count;
  public bool $me_voted;
}
