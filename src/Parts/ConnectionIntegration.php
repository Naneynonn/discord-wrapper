<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class ConnectionIntegration
{
  public string $id;
  public string $type;
  public ?string $name = null;
  public ?IntegrationAccount $account = null;
  public ?PartialGuild $guild = null;
  public ?string $application_id = null;
}
