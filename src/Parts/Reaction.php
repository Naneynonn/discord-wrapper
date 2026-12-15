<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class Reaction
{
  public int $count;
  public ReactionCountDetails $count_details;
  public bool $me;
  public bool $me_burst;
  public PartialEmoji $emoji;
  public array $burst_colors;
}
