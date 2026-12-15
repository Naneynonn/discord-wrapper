<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\{ChannelType, VideoQualityMode, SortOrderType, ForumLayoutType};
use DiscordWrapper\Mapping\ArrayMapping;

final class GuildTemplateChannel
{
  public int|string $id;
  public ChannelType $type;
  public ?string $name = null;
  public ?int $position = null;
  public ?string $topic = null;
  public ?int $bitrate = null;
  public ?int $user_limit = null;
  public ?bool $nsfw = null;
  public ?int $rate_limit_per_user = null;
  public int|string|null $parent_id = null;
  public ?int $default_auto_archive_duration = null;
  public ?int $default_thread_rate_limit_per_user = null;
  public ?string $rtc_region = null;
  public ?VideoQualityMode $video_quality_mode = null;
  public ?int $flags = null;
  public ?DefaultReaction $default_reaction_emoji = null;
  public ?SortOrderType $default_sort_order = null;
  public ?ForumLayoutType $default_forum_layout = null;

  /** @var GuildTemplateOverwrite[]|null */
  #[ArrayMapping(GuildTemplateOverwrite::class)]
  public ?array $permission_overwrites = null;

  /** @var ForumTag[]|null */
  #[ArrayMapping(ForumTag::class)]
  public ?array $available_tags = null;
}
