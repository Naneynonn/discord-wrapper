<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class PartialIntegration
{
  public string $id;
  public string $name;
  public string $type;
  public IntegrationAccount $account;
  public ?string $application_id = null;
}
