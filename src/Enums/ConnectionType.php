<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum ConnectionType: string
{
  case AMAZON_MUSIC = 'amazon-music';
  case BLUESKY = 'bluesky';
  case BUNGIE = 'bungie';
  case CRUNCHYROLL = 'crunchyroll';
  case DOMAIN = 'domain';
  case EBAY = 'ebay';
  case EPICGAMES = 'epicgames';
  case FACEBOOK = 'facebook';
  case GITHUB = 'github';
  case INSTAGRAM = 'instagram';
  case MASTODON = 'mastodon';
  case PAYPAL = 'paypal';
  case PLAYSTATION = 'playstation';
  case REDDIT = 'reddit';
  case ROBLOX = 'roblox';
  case SKYPE = 'skype';
  case SPOTIFY = 'spotify';
  case STEAM = 'steam';
  case TIKTOK = 'tiktok';
  case TWITCH = 'twitch';
  case TWITTER = 'twitter';
  case XBOX = 'xbox';
  case YOUTUBE = 'youtube';

  // Additional values (not guaranteed by the public API).
  case BATTLENET = 'battlenet';
  case CONTACTS = 'contacts';
  case LEAGUEOFLEGENDS = 'leagueoflegends';
  case PLAYSTATION_STG = 'playstation-stg';
  case RIOTGAMES = 'riotgames';
  case SAMSUNG = 'samsung';
  case SOUNDCLOUD = 'soundcloud';
}
