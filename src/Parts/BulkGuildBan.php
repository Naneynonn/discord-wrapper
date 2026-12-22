<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class BulkGuildBan
{
  use ResultTrait;

  /** @var string[] */
  public array $banned_users;

  /** @var string[] */
  public array $failed_users;
}
