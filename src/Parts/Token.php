<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;

use DiscordWrapper\Enums\Scope;

final class Token
{
  use ResultTrait;

  public string $access_token;
  public string $token_type;
  public int $expires_in;
  public ?string $refresh_token = null;
  public string $scope;
  public ?array $guild = null;
  public ?Webhook $webhook = null;
  public readonly Carbon $issued_at;

  public function __construct()
  {
    $this->issued_at = Carbon::now('UTC');
  }

  public Carbon $expires_at {
    get => $this->issued_at->copy()->addSeconds($this->expires_in);
  }

  public function isExpired(int $leeway = 30): bool
  {
    return Carbon::now('UTC')->addSeconds($leeway) >= $this->expires_at;
  }

  public function hasScope(Scope $scope): bool
  {
    return in_array($scope->value, explode(' ', $this->scope), true);
  }
}
