<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class AuditLogChange
{
  public string $key;
  public mixed $old_value = null;
  public mixed $new_value = null;
}
