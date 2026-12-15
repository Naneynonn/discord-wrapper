<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Channel;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\{ChannelType, ChannelFlag, VideoQualityMode, ThreadAutoArchiveDuration, SortOrderType, ForumLayoutType};

use InvalidArgumentException;

final class ChannelBuilder
{
  use GetNew;

  private array $data = [];

  public function name(string $name): self
  {
    if (preg_match('/\A.{1,100}\z/us', $name) !== 1) {
      throw new InvalidArgumentException('Invalid name length');
    }

    $this->data['name'] = $name;
    return $this;
  }

  public function type(ChannelType $type): self
  {
    $this->data['type'] = $type->value;
    return $this;
  }

  public function position(?int $position): self
  {
    $this->data['position'] = $position;
    return $this;
  }

  public function topic(?string $topic): self
  {
    if ($topic !== null && preg_match('/\A.{0,4096}\z/us', $topic) !== 1) {
      throw new InvalidArgumentException('Invalid topic length');
    }

    $this->data['topic'] = $topic;
    return $this;
  }

  public function icon(?string $icon): self
  {
    $this->data['icon'] = $icon;
    return $this;
  }

  public function nsfw(?bool $nsfw = true): self
  {
    $this->data['nsfw'] = $nsfw;
    return $this;
  }

  public function rateLimitPerUser(?int $rate_limit_per_user): self
  {
    if ($rate_limit_per_user !== null && ($rate_limit_per_user < 0 || $rate_limit_per_user > 21600)) {
      throw new InvalidArgumentException('Invalid rate_limit_per_user');
    }

    $this->data['rate_limit_per_user'] = $rate_limit_per_user;
    return $this;
  }

  public function bitrate(?int $bitrate): self
  {
    if ($bitrate !== null && ($bitrate < 8000)) {
      throw new InvalidArgumentException('Invalid bitrate');
    }

    $this->data['bitrate'] = $bitrate;
    return $this;
  }

  public function userLimit(?int $user_limit): self
  {
    if ($user_limit !== null && ($user_limit < 0 || $user_limit > 10000)) {
      throw new InvalidArgumentException('Invalid user_limit');
    }

    $this->data['user_limit'] = $user_limit;
    return $this;
  }

  public function parentId(?string $parent_id): self
  {
    $this->data['parent_id'] = $parent_id;
    return $this;
  }

  public function rtcRegion(?string $rtc_region): self
  {
    $this->data['rtc_region'] = $rtc_region;
    return $this;
  }

  public function videoQualityMode(?VideoQualityMode $video_quality_mode): self
  {
    $this->data['video_quality_mode'] = $video_quality_mode?->value;
    return $this;
  }

  public function defaultAutoArchiveDuration(?ThreadAutoArchiveDuration $default_auto_archive_duration): self
  {
    $this->data['default_auto_archive_duration'] = $default_auto_archive_duration?->value;
    return $this;
  }

  public function flags(ChannelFlag ...$values): self
  {
    $value = 0;
    foreach ($values as $item) {
      $value |= $item->value;
    }

    $this->data['flags'] = $value;
    return $this;
  }

  public function defaultThreadRateLimitPerUser(int $default_thread_rate_limit_per_user): self
  {
    if ($default_thread_rate_limit_per_user < 0 || $default_thread_rate_limit_per_user > 21600) {
      throw new InvalidArgumentException('Invalid default_thread_rate_limit_per_user');
    }

    $this->data['default_thread_rate_limit_per_user'] = $default_thread_rate_limit_per_user;
    return $this;
  }

  public function defaultSortOrder(?SortOrderType $default_sort_order): self
  {
    $this->data['default_sort_order'] = $default_sort_order?->value;
    return $this;
  }

  public function defaultForumLayout(ForumLayoutType $default_forum_layout): self
  {
    $this->data['default_forum_layout'] = $default_forum_layout->value;
    return $this;
  }

  public function archived(bool $archived = true): self
  {
    $this->data['archived'] = $archived;
    return $this;
  }

  public function autoArchiveDuration(ThreadAutoArchiveDuration $auto_archive_duration): self
  {
    $this->data['auto_archive_duration'] = $auto_archive_duration->value;
    return $this;
  }

  public function locked(bool $locked = true): self
  {
    $this->data['locked'] = $locked;
    return $this;
  }

  public function invitable(bool $invitable = true): self
  {
    $this->data['invitable'] = $invitable;
    return $this;
  }

  public function appliedTags(string ...$ids): self
  {
    $ids = array_values(array_unique($ids));
    if (count($ids) > 5) {
      throw new InvalidArgumentException('Too many applied_tags');
    }
    $this->data['applied_tags'] = $ids;
    return $this;
  }

  public function permissionOverwrite(string $id, PermissionOverwriteBuilder $overwrite): self
  {
    $this->data['permission_overwrites'][] = ['id' => $id, ...$overwrite->get()];
    return $this;
  }

  public function clearPermissionOverwrites(): self
  {
    $this->data['permission_overwrites'] = [];
    return $this;
  }

  public function availableTags(ForumTagBuilder ...$tags): self
  {
    if (count($tags) > 20) {
      throw new InvalidArgumentException('At most 20 tags are allowed');
    }

    $this->data['available_tags'] = array_values(array_map(static fn(ForumTagBuilder $tag): array => $tag->get(), $tags));
    return $this;
  }

  public function defaultReactionEmoji(?string $emoji_id = null, ?string $emoji_name = null): self
  {
    if ($emoji_id !== null && $emoji_name !== null) {
      throw new InvalidArgumentException('Only one emoji can be specified');
    }

    $this->data['default_reaction_emoji'] = $emoji_id === null && $emoji_name === null
      ? null
      : ['emoji_id' => $emoji_id, 'emoji_name' => $emoji_name];
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
  public function getForModify(): array
  {
    if (isset($this->data['type']) && !in_array($this->data['type'], [ChannelType::GUILD_TEXT->value, ChannelType::GUILD_ANNOUNCEMENT->value], true)) {
      throw new InvalidArgumentException('Only text and announcement conversion is supported');
    }
    return $this->get();
  }

  public function getForCreate(): array
  {
    if (!isset($this->data['name'])) {
      throw new InvalidArgumentException('Channel name is required');
    }
    if (isset($this->data['type']) && !in_array($this->data['type'], array_column([ChannelType::GUILD_TEXT, ChannelType::GUILD_VOICE, ChannelType::GUILD_CATEGORY, ChannelType::GUILD_ANNOUNCEMENT, ChannelType::GUILD_STAGE_VOICE, ChannelType::GUILD_FORUM, ChannelType::GUILD_MEDIA], 'value'), true)) {
      throw new InvalidArgumentException('Invalid guild channel type');
    }
    if (array_intersect_key($this->data, array_flip(['icon', 'archived', 'auto_archive_duration', 'locked', 'invitable', 'applied_tags'])) !== []) {
      throw new InvalidArgumentException('Unsupported channel creation parameters');
    }
    if (isset($this->data['topic']) && preg_match('/\A.{0,1024}\z/us', $this->data['topic']) !== 1) {
      throw new InvalidArgumentException('Invalid topic length for channel creation');
    }
    return $this->get();
  }
}
