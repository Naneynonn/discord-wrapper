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

  private Carbon $issuedAt;

  public Carbon $issued_at {
    get => $this->issuedAt->copy();
  }

  public Carbon $expires_at {
    get => $this->issuedAt->copy()->addSeconds($this->expires_in);
  }

  public function __construct()
  {
    $this->issuedAt = Carbon::now('UTC');
  }

  public function applyRefresh(self $token): void
  {
    $this->access_token = $token->access_token;
    $this->token_type = $token->token_type;
    $this->expires_in = $token->expires_in;
    $this->refresh_token = $token->refresh_token ?? $this->refresh_token;
    $this->scope = $token->scope;
    $this->issuedAt = $token->issued_at;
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
