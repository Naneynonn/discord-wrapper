<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\{ApplicationCommandOptionType, ChannelType};
use DiscordWrapper\Mapping\ArrayMapping;

final class ApplicationCommandOption
{
  public ApplicationCommandOptionType $type;
  public string $name;
  public ?array $name_localizations = null;
  public string $description;
  public ?array $description_localizations = null;
  public ?bool $required = null;
  public int|float|null $min_value = null;
  public int|float|null $max_value = null;
  public ?int $min_length = null;
  public ?int $max_length = null;
  public ?bool $autocomplete = null;
  public ?array $file_types = null;

  /** @var ApplicationCommandOptionChoice[]|null */
  #[ArrayMapping(ApplicationCommandOptionChoice::class)]
  public ?array $choices = null;

  /** @var ApplicationCommandOption[]|null */
  #[ArrayMapping(ApplicationCommandOption::class)]
  public ?array $options = null;

  /** @var ChannelType[]|null */
  #[ArrayMapping(ChannelType::class)]
  public ?array $channel_types = null;
}
