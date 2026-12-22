<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;

final class GuildTemplate
{
  use ResultTrait;

  public string $code;
  public string $name;
  public ?string $description;
  public int $usage_count;
  public string $creator_id;
  public User $creator;
  public Carbon $created_at;
  public Carbon $updated_at;
  public string $source_guild_id;
  public GuildTemplateSnapshot $serialized_source_guild;
  public ?bool $is_dirty;
}
