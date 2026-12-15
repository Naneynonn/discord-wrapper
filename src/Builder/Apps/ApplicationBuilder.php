<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Apps;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\{ApplicationEventWebhookStatus, ApplicationFlag, ApplicationIntegrationType};

use InvalidArgumentException;

final class ApplicationBuilder
{
  use GetNew;

  private array $data = [];

  public function customInstallUrl(string $customInstallUrl): self
  {
    $this->data['custom_install_url'] = $customInstallUrl;
    return $this;
  }

  public function description(string $description): self
  {
    $this->data['description'] = $description;
    return $this;
  }

  public function roleConnectionsVerificationUrl(string $roleConnectionsVerificationUrl): self
  {
    $this->data['role_connections_verification_url'] = $roleConnectionsVerificationUrl;
    return $this;
  }

  public function icon(?string $icon): self
  {
    $this->data['icon'] = $icon;
    return $this;
  }

  public function coverImage(?string $coverImage): self
  {
    $this->data['cover_image'] = $coverImage;
    return $this;
  }

  public function interactionsEndpointUrl(string $interactionsEndpointUrl): self
  {
    $this->data['interactions_endpoint_url'] = $interactionsEndpointUrl;
    return $this;
  }

  public function eventWebhooksUrl(string $eventWebhooksUrl): self
  {
    $this->data['event_webhooks_url'] = $eventWebhooksUrl;
    return $this;
  }

  public function installParams(InstallParamsBuilder $params): self
  {
    $this->data['install_params'] = $params->get();
    return $this;
  }

  public function integrationTypeConfig(ApplicationIntegrationType $type, InstallParamsBuilder $params): self
  {
    $this->data['integration_types_config'][$type->value] = ['oauth2_install_params' => $params->get()];
    return $this;
  }

  public function flags(ApplicationFlag ...$flags): self
  {
    $value = 0;
    foreach ($flags as $flag) {
      if (!in_array($flag, [ApplicationFlag::GATEWAY_PRESENCE_LIMITED, ApplicationFlag::GATEWAY_GUILD_MEMBERS_LIMITED, ApplicationFlag::GATEWAY_MESSAGE_CONTENT_LIMITED], true)) {
        throw new InvalidArgumentException('Application flag cannot be edited via this endpoint');
      }

      $value |= $flag->value;
    }

    $this->data['flags'] = $value;
    return $this;
  }

  public function tags(string ...$tags): self
  {
    if (count($tags) > 5 || array_any($tags, static fn(string $tag): bool => preg_match('/\A.{0,20}\z/us', $tag) !== 1)) {
      throw new InvalidArgumentException('Expected at most 5 tags of up to 20 characters');
    }

    $this->data['tags'] = array_values($tags);
    return $this;
  }

  public function eventWebhooksStatus(ApplicationEventWebhookStatus $status): self
  {
    if ($status === ApplicationEventWebhookStatus::DISABLED_BY_DISCORD) {
      throw new InvalidArgumentException('Only enabled and disabled statuses can be set');
    }

    $this->data['event_webhooks_status'] = $status->value;
    return $this;
  }

  public function eventWebhooksTypes(string ...$types): self
  {
    $this->data['event_webhooks_types'] = array_values($types);
    return $this;
  }

  public function get(): array
  {
    $data = $this->data;

    if (isset($data['integration_types_config'])) {
      $data['integration_types_config'] = (object) $data['integration_types_config'];
    }

    return $data;
  }
}
