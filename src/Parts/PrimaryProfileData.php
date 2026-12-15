<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class PrimaryProfileData
{
  public ?string $season = null;
  public ?string $rank_name = null;
  public ?ProfileMedia $rank_image = null;
  public ?string $highest_rank = null;
  public ?ProfileMedia $highest_rank_image = null;
  public ?string $featured_played_character = null;
  public ?ProfileMedia $featured_played_character_image = null;
  public ?float $playtime_hours = null;
  public ?int $total_wins = null;
  public ?int $current_period_wins = null;
  public ?int $total_games = null;
  public ?int $current_period_games = null;
  public ?int $total_kills = null;
  public ?int $current_period_kills = null;
  public ?int $total_assists = null;
  public ?int $current_period_assists = null;
  public ?int $total_deaths = null;
  public ?int $current_period_deaths = null;
}
