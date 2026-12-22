<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum GuildBadgeType: int
{
  case SWORD = 0;
  case WATER_DROP = 1;
  case SKULL = 2;
  case TOADSTOOL = 3;
  case MOON = 4;
  case LIGHTNING = 5;
  case LEAF = 6;
  case HEART = 7;
  case FIRE = 8;
  case COMPASS = 9;

    // Legacy badge types.
  case CROSSHAIRS = 10;
  case FLOWER = 11;
  case FORCE = 12;
  case GEM = 13;
  case LAVA = 14;
  case PSYCHIC = 15;
  case SMOKE = 16;
  case SNOW = 17;
  case SOUND = 18;
  case SUN = 19;
  case WIND = 20;

  case BUNNY = 21;
  case DOG = 22;
  case FROG = 23;
  case GOAT = 24;
  case CAT = 25;
  case DIAMOND = 26;
  case CROWN = 27;
  case TROPHY = 28;
  case MONEY_BAG = 29;
  case DOLLAR_SIGN = 30;
  case CLOVER = 31;
  case BLOSSOM = 32;
  case POTTED_PLANT = 33;
  case MAPLE = 34;
  case WILTED_FLOWER = 35;
  case BUTTERFLY = 36;
  case SNAIL = 37;
  case CATERPILLAR = 38;
  case SPIDER = 39;
  case BEE = 40;
}
