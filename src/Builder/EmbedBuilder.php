<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder;

use Carbon\Carbon;
use InvalidArgumentException;

final class EmbedBuilder
{
  use GetNew;

  private array $data = [];

  public static function create(): self
  {
    return self::new();
  }

  public function title(string $title): self
  {
    if (preg_match('/\A.{0,256}\z/us', trim($title)) !== 1) {
      throw new InvalidArgumentException('Invalid embed title');
    }
    $this->data['title'] = $title;
    return $this;
  }

  public function description(string $description): self
  {
    if (preg_match('/\A.{0,4096}\z/us', trim($description)) !== 1) {
      throw new InvalidArgumentException('Invalid embed description');
    }
    $this->data['description'] = $description;
    return $this;
  }

  public function url(string $url): self
  {
    $this->data['url'] = $url;
    return $this;
  }

  public function color(int $color): self
  {
    if ($color < 0 || $color > 0xFFFFFF) {
      throw new InvalidArgumentException('Invalid embed color');
    }
    $this->data['color'] = $color;
    return $this;
  }

  public function colorHex(string $hex): self
  {
    if (preg_match('/\A#?[0-9a-fA-F]{6}\z/', $hex) !== 1) {
      throw new InvalidArgumentException('Invalid embed color');
    }
    return $this->color(hexdec(ltrim($hex, '#')));
  }

  public function timestamp(Carbon|string $iso8601): self
  {
    $this->data['timestamp'] = is_string($iso8601) ? $iso8601 : $iso8601->toIso8601String();
    return $this;
  }

  public function footer(string $text, ?string $iconUrl = null): self
  {
    if (preg_match('/\A.{0,2048}\z/us', trim($text)) !== 1) {
      throw new InvalidArgumentException('Invalid embed footer');
    }
    $this->data['footer'] = array_filter([
      'text'     => $text,
      'icon_url' => $iconUrl,
    ], static fn(?string $value): bool => $value !== null);
    return $this;
  }

  public function image(string $url): self
  {
    $this->data['image'] = ['url' => $url];
    return $this;
  }

  public function thumbnail(string $url): self
  {
    $this->data['thumbnail'] = ['url' => $url];
    return $this;
  }

  public function author(string $name, ?string $url = null, ?string $iconUrl = null): self
  {
    if (preg_match('/\A.{0,256}\z/us', trim($name)) !== 1) {
      throw new InvalidArgumentException('Invalid embed author');
    }
    $this->data['author'] = array_filter([
      'name'     => $name,
      'url'      => $url,
      'icon_url' => $iconUrl,
    ], static fn(?string $value): bool => $value !== null);
    return $this;
  }

  public function addField(string $name, string $value, bool $inline = false): self
  {
    if (count($this->data['fields'] ?? []) >= 25 || preg_match('/\A.{1,256}\z/us', trim($name)) !== 1 || preg_match('/\A.{1,1024}\z/us', trim($value)) !== 1) {
      throw new InvalidArgumentException('Invalid embed field or too many fields');
    }
    $this->data['fields'][] = [
      'name'   => $name,
      'value'  => $value,
      'inline' => $inline,
    ];
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }

  public function toArray(): array
  {
    return $this->get();
  }
}
