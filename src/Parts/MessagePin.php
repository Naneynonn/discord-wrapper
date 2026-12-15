<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;

final class MessagePin
{
  public Carbon $pinned_at;
  public Message $message;
}
