<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\{ApplicationCommandTypes, ApplicationCommandHandlerType, ApplicationIntegrationType, InteractionContextType};
use DiscordWrapper\Mapping\ArrayMapping;

final class ApplicationCommand
{
  public string $id;
  public ?ApplicationCommandTypes $type = null;
  public string $application_id;
  public ?string $guild_id = null;
  public string $name;
  public ?array $name_localizations = null;
  public string $description;
  public ?array $description_localizations = null;
  public ?string $default_member_permissions;
  public ?bool $dm_permission = null;
  public ?bool $default_permission = null;
  public ?bool $nsfw = null;
  public string $version;
  public ?ApplicationCommandHandlerType $handler = null;

  /** @var ApplicationCommandOption[]|null */
  #[ArrayMapping(ApplicationCommandOption::class)]
  public ?array $options = null;

  /** @var ApplicationIntegrationType[]|null */
  #[ArrayMapping(ApplicationIntegrationType::class)]
  public ?array $integration_types = null;

  /** @var InteractionContextType[]|null */
  #[ArrayMapping(InteractionContextType::class)]
  public ?array $contexts = null;
}
