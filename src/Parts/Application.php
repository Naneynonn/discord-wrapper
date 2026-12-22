<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\ApplicationEventWebhookStatus;
use DiscordWrapper\Mapping\ArrayMapping;

final class Application
{
  use ResultTrait;

  public string $id;
  public string $name;
  public ?string $icon;
  public string $description;
  /** @var string[]|null */
  public ?array $rpc_origins = null;
  public bool $bot_public;
  public bool $bot_require_code_grant;
  public ?PartialUser $bot = null;
  public ?string $terms_of_service_url = null;
  public ?string $privacy_policy_url = null;
  public ?PartialUser $owner = null;
  public string $verify_key;
  public ?Team $team;
  public ?string $guild_id = null;
  public ?PartialGuild $guild = null;
  public ?string $primary_sku_id = null;
  public ?string $slug = null;
  public ?string $cover_image = null;
  public ?int $flags = null;
  public ?string $flags_new = null;
  public ?int $approximate_guild_count = null;
  public ?int $approximate_user_install_count = null;
  public ?int $approximate_user_authorization_count = null;
  /** @var string[]|null */
  public ?array $redirect_uris = null;
  public ?string $interactions_endpoint_url = null;
  public ?string $role_connections_verification_url = null;
  public ?string $event_webhooks_url = null;
  public ?ApplicationEventWebhookStatus $event_webhooks_status = null;
  /** @var string[]|null */
  public ?array $event_webhooks_types = null;
  /** @var string[]|null */
  public ?array $tags = null;
  public ?InstallParams $install_params = null;

  /** @var array<int, ApplicationIntegrationTypeConfiguration>|null */
  #[ArrayMapping(ApplicationIntegrationTypeConfiguration::class)]
  public ?array $integration_types_config = null;

  public ?string $custom_install_url = null;
}
