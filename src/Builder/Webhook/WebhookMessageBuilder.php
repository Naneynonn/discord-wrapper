<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Webhook;

use DiscordWrapper\Builder\{EmbedBuilder, GetNew};
use DiscordWrapper\Builder\Message\{AllowedMentionsBuilder, PollBuilder};
use DiscordWrapper\Enums\MessageFlag;

use InvalidArgumentException;

final class WebhookMessageBuilder
{
  use GetNew;

  private array $data = [];
  private array $query = [];
  private array $files = [];

  public function content(?string $content): self
  {
    $this->data['content'] = $content;
    return $this;
  }

  public function username(string $username): self
  {
    $this->data['username'] = $username;
    return $this;
  }

  public function avatarUrl(string $avatar_url): self
  {
    $this->data['avatar_url'] = $avatar_url;
    return $this;
  }

  public function tts(bool $tts = true): self
  {
    $this->data['tts'] = $tts;
    return $this;
  }

  public function addEmbed(EmbedBuilder|array $embed): self
  {
    $this->data['embeds'][] = is_array($embed) ? $embed : $embed->get();
    return $this;
  }

  public function clearEmbeds(): self
  {
    $this->data['embeds'] = [];
    return $this;
  }

  public function addComponent(object|array $component): self
  {
    if (!is_array($component)) {
      if (!is_callable([$component, 'toArray'])) {
        throw new InvalidArgumentException('Invalid component builder');
      }
      $component = $component->toArray();
    }

    $this->data['components'][] = $component;
    return $this;
  }

  public function clearComponents(): self
  {
    $this->data['components'] = [];
    return $this;
  }

  public function allowedMentions(AllowedMentionsBuilder|array|null $mentions): self
  {
    $this->data['allowed_mentions'] = is_array($mentions) ? ($mentions ?: new \stdClass()) : $mentions?->get();
    return $this;
  }

  public function flags(MessageFlag ...$flags): self
  {
    $value = 0;
    foreach ($flags as $flag) {
      $value |= $flag->value;
    }

    return $this->flagMask($value);
  }

  public function flagMask(int $flags): self
  {
    $this->data['flags'] = $flags;
    return $this;
  }

  public function componentsV2(): self
  {
    $this->data['flags'] = ($this->data['flags'] ?? 0) | MessageFlag::IS_COMPONENTS_V2->value;
    return $this;
  }

  public function threadName(string $thread_name): self
  {
    $this->data['thread_name'] = $thread_name;
    return $this;
  }

  public function appliedTags(string ...$ids): self
  {
    $this->data['applied_tags'] = array_values(array_unique($ids));
    return $this;
  }

  public function poll(PollBuilder|array|null $poll): self
  {
    $this->data['poll'] = is_array($poll) ? $poll : $poll?->get();
    return $this;
  }

  public function keepAttachment(string $id, ?string $filename = null, ?string $description = null): self
  {
    $this->data['attachments'][] = array_filter(['id' => $id, 'filename' => $filename, 'description' => $description], static fn(?string $value): bool => $value !== null);
    return $this;
  }

  public function clearAttachments(): self
  {
    $this->data['attachments'] = [];
    $this->files = [];
    return $this;
  }

  public function file(string $filename, string $contents, ?string $description = null): self
  {
    $id = count($this->files);
    $attachment = ['id' => $id, 'filename' => $filename];
    if ($description !== null) {
      $attachment['description'] = $description;
    }

    $this->data['attachments'][] = $attachment;
    $this->files[] = ['name' => "files[{$id}]", 'contents' => $contents, 'filename' => $filename];
    return $this;
  }

  public function wait(bool $wait = true): self
  {
    $this->query['wait'] = $wait ? 'true' : 'false';
    return $this;
  }

  public function threadId(string $thread_id): self
  {
    $this->query['thread_id'] = $thread_id;
    return $this;
  }

  public function withComponents(bool $with_components = true): self
  {
    $this->query['with_components'] = $with_components ? 'true' : 'false';
    return $this;
  }

  public function hasFiles(): bool
  {
    return $this->files !== [];
  }

  private function payload(bool $edit = false): array
  {
    $data = $this->data;
    $allowed = MessageFlag::SUPPRESS_EMBEDS->value | MessageFlag::IS_COMPONENTS_V2->value;

    if ($edit) {
      unset($data['username'], $data['avatar_url'], $data['tts'], $data['thread_name'], $data['applied_tags']);
    } else {
      $allowed |= MessageFlag::SUPPRESS_NOTIFICATIONS->value;
      $data = array_filter($data, static fn(mixed $value): bool => $value !== null);
      if (array_any($data['attachments'] ?? [], static fn(array $attachment): bool => is_string($attachment['id']))) {
        throw new InvalidArgumentException('Existing attachments can only be retained when editing');
      }
    }

    if ((($data['flags'] ?? 0) & ~$allowed) !== 0) {
      throw new InvalidArgumentException('Invalid webhook message flags');
    }

    if ((($data['flags'] ?? 0) & MessageFlag::IS_COMPONENTS_V2->value) !== 0) {
      if ($this->hasFiles() || array_any(['content', 'embeds', 'poll'], static fn(string $key): bool => isset($data[$key]) && $data[$key] !== [] && $data[$key] !== '')) {
        throw new InvalidArgumentException('Components V2 cannot be combined with content, embeds, files or poll');
      }

      if ($edit) {
        $data['content'] = null;
        $data['embeds'] = [];
      } else {
        unset($data['content'], $data['embeds'], $data['poll']);
      }
    }

    if (!$edit && !$this->hasFiles() && !array_any(['content', 'embeds', 'components', 'poll'], static fn(string $key): bool => isset($data[$key]) && $data[$key] !== '' && $data[$key] !== [])) {
      throw new InvalidArgumentException('Webhook message requires content');
    }

    return $data;
  }

  public function get(): array
  {
    if ($this->hasFiles()) {
      throw new InvalidArgumentException('Use getMultipart() when uploading files');
    }

    return $this->payload();
  }

  public function getForModify(): array
  {
    if ($this->hasFiles()) {
      throw new InvalidArgumentException('Use getMultipart() when uploading files');
    }

    return $this->payload(edit: true);
  }

  public function getMultipart(bool $edit = false): array
  {
    return [
      ['name' => 'payload_json', 'contents' => json_encode($this->payload(edit: $edit) ?: new \stdClass(), JSON_THROW_ON_ERROR)],
      ...$this->files
    ];
  }

  public function getQuery(bool $edit = false): array
  {
    $query = $this->query;

    if ($edit) {
      unset($query['wait']);
    }

    if (array_key_exists('components', $this->data)) {
      $query += ['with_components' => 'true'];
    }

    return $query;
  }

  public function getOptions(bool $edit = false): array
  {
    return [
      ...($this->hasFiles() ? ['multipart' => $this->getMultipart(edit: $edit)] : ['json' => ($edit ? $this->getForModify() : $this->get()) ?: new \stdClass()]),
      'query' => $this->getQuery(edit: $edit)
    ];
  }
}
