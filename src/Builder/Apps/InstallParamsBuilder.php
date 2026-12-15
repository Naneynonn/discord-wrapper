<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Apps;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\{Permission, Scope};

final class InstallParamsBuilder
{
  use GetNew;

  private array $data = ['scopes' => [], 'permissions' => '0'];

  public function scopes(Scope ...$scopes): self
  {
    $this->data['scopes'] = array_values(array_unique(array_column($scopes, 'value')));
    return $this;
  }

  public function permissions(Permission ...$permissions): self
  {
    $value = 0;
    foreach ($permissions as $permission) {
      $value |= $permission->value;
    }

    $this->data['permissions'] = (string) $value;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
