<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;

final class MessageCall
{
  public array $participants;
  public ?Carbon $ended_timestamp = null;
}
