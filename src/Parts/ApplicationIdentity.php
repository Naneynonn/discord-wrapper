<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class ApplicationIdentity
{
  public string $user_id;
  public string $provider_type;
  public ?string $provider_id = null;
  public string $provider_issued_user_id;
}
