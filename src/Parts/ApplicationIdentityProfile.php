<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class ApplicationIdentityProfile
{
  use ResultTrait;

  public ?string $username;
  public ?array $metadata;
  public ?ProfileData $data;
}
