<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class ActivityInstance
{
  use ResultTrait;

  public string $application_id;
  public string $instance_id;
  public string $launch_id;
  public ActivityLocation $location;
  /** @var string[] */
  public array $users;
}
