<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Builder\Channel\{ChannelBuilder, PermissionOverwriteBuilder, InviteBuilder, ThreadFromMessageBuilder, ThreadWithoutMessageBuilder, ForumThreadBuilder, ThreadMembersBuilder, ArchivedThreadsBuilder, JoinedArchivedThreadsBuilder, GroupDMRecipientBuilder};
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Http\Request;
use DiscordWrapper\Parts\{ArchivedThreads, Channel as ChannelPart, ChannelPermissions, FollowedChannel, Invite, Thread, ThreadMember};

use GuzzleHttp\Promise\PromiseInterface;

final readonly class Channel extends AbstractRest
{
  public function getChannel(string $channel_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "channels/{$channel_id}",
      ttl: $ttl,
      part: ChannelPart::class
    );
  }

  public function modifyChannel(string $channel_id, ChannelBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->getForModify();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "channels/{$channel_id}",
      options: [
        'json' => $params ?: new \stdClass(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: ChannelPart::class
    );
  }

  public function getChannelMemberPermissions(string $channel_id, string $user_id, bool|array $params = [], int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "channels/{$channel_id}/permissions/member/{$user_id}",
      options: ['query' => is_array($params) ? $params : ['implicit' => $params]],
      ttl: $ttl,
      part: ChannelPermissions::class
    );
  }

  public function getChannelRolePermissions(string $channel_id, string $role_id, bool|array $params = [], int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "channels/{$channel_id}/permissions/role/{$role_id}",
      options: ['query' => is_array($params) ? $params : ['implicit' => $params]],
      ttl: $ttl,
      part: ChannelPermissions::class
    );
  }

  public function setVoiceChannelStatus(string $channel_id, ?string $status, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "channels/{$channel_id}/voice-status",
      options: [
        'json' => ['status' => $status],
        'headers' => Request::withAuditLogReason(reason: $reason)
      ]
    );
  }

  public function deleteChannel(string $channel_id, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "channels/{$channel_id}",
      options: ['headers' => Request::withAuditLogReason(reason: $reason)],
      part: ChannelPart::class
    );
  }

  public function closeChannel(string $channel_id, ?string $reason = null): PromiseInterface
  {
    return $this->deleteChannel(channel_id: $channel_id, reason: $reason);
  }

  public function editChannelPermissions(string $channel_id, string $overwrite_id, PermissionOverwriteBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "channels/{$channel_id}/permissions/{$overwrite_id}",
      options: [
        'json' => is_array($params) ? $params : $params->get(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ]
    );
  }

  public function getChannelInvites(string $channel_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "channels/{$channel_id}/invites",
      ttl: $ttl,
      part: Invite::class,
      many: true
    );
  }

  public function createChannelInvite(string $channel_id, InviteBuilder|array $params = [], ?string $reason = null, bool $multipart = false): PromiseInterface
  {
    if (!is_array($params)) {
      $multipart = $multipart || $params->hasFile();
      $params = $multipart ? $params->getMultipart() : $params->get();
    }

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "channels/{$channel_id}/invites",
      options: [
        ($multipart ? 'multipart' : 'json') => $multipart ? $params : ($params === [] ? new \stdClass() : $params),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: Invite::class
    );
  }

  public function deleteChannelPermission(string $channel_id, string $overwrite_id, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "channels/{$channel_id}/permissions/{$overwrite_id}",
      options: ['headers' => Request::withAuditLogReason(reason: $reason)]
    );
  }

  public function followAnnouncementChannel(string $channel_id, string|array $params, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "channels/{$channel_id}/followers",
      options: [
        'json' => is_array($params) ? $params : ['webhook_channel_id' => $params],
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: FollowedChannel::class
    );
  }

  public function triggerTypingIndicator(string $channel_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "channels/{$channel_id}/typing"
    );
  }

  public function groupDMAddRecipient(string $channel_id, string $user_id, GroupDMRecipientBuilder|array $params): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "channels/{$channel_id}/recipients/{$user_id}",
      options: ['json' => is_array($params) ? $params : $params->get()]
    );
  }

  public function groupDMRemoveRecipient(string $channel_id, string $user_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "channels/{$channel_id}/recipients/{$user_id}"
    );
  }

  public function startThreadFromMessage(string $channel_id, string $message_id, ThreadFromMessageBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "channels/{$channel_id}/messages/{$message_id}/threads",
      options: [
        'json' => is_array($params) ? $params : $params->get(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: Thread::class
    );
  }

  public function startThreadWithoutMessage(string $channel_id, ThreadWithoutMessageBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "channels/{$channel_id}/threads",
      options: [
        'json' => is_array($params) ? $params : $params->get(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: Thread::class
    );
  }

  public function startThreadInForumOrMediaChannel(string $channel_id, ForumThreadBuilder|array $params, ?string $reason = null, bool $multipart = false): PromiseInterface
  {
    if (!is_array($params)) {
      $multipart = $multipart || $params->hasFiles();
      $params = $multipart ? $params->getMultipart() : $params->get();
    }

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "channels/{$channel_id}/threads",
      options: [
        ($multipart ? 'multipart' : 'json') => $params,
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: Thread::class
    );
  }

  public function joinThread(string $channel_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "channels/{$channel_id}/thread-members/@me"
    );
  }

  public function addThreadMember(string $channel_id, string $user_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "channels/{$channel_id}/thread-members/{$user_id}"
    );
  }

  public function leaveThread(string $channel_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "channels/{$channel_id}/thread-members/@me"
    );
  }

  public function removeThreadMember(string $channel_id, string $user_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "channels/{$channel_id}/thread-members/{$user_id}"
    );
  }

  public function getThreadMember(string $channel_id, string $user_id, bool|array $params = [], int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "channels/{$channel_id}/thread-members/{$user_id}",
      options: ['query' => is_array($params) ? $params : ['with_member' => $params]],
      ttl: $ttl,
      part: ThreadMember::class
    );
  }

  public function listThreadMembers(string $channel_id, ThreadMembersBuilder|array $params = [], int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "channels/{$channel_id}/thread-members",
      options: ['query' => is_array($params) ? $params : $params->get()],
      ttl: $ttl,
      part: ThreadMember::class,
      many: true
    );
  }

  public function listPublicArchivedThreads(string $channel_id, ArchivedThreadsBuilder|array $params = [], int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "channels/{$channel_id}/threads/archived/public",
      options: ['query' => is_array($params) ? $params : $params->get()],
      ttl: $ttl,
      part: ArchivedThreads::class
    );
  }

  public function listPrivateArchivedThreads(string $channel_id, ArchivedThreadsBuilder|array $params = [], int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "channels/{$channel_id}/threads/archived/private",
      options: ['query' => is_array($params) ? $params : $params->get()],
      ttl: $ttl,
      part: ArchivedThreads::class
    );
  }

  public function listJoinedPrivateArchivedThreads(string $channel_id, JoinedArchivedThreadsBuilder|array $params = [], int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "channels/{$channel_id}/users/@me/threads/archived/private",
      options: ['query' => is_array($params) ? $params : $params->get()],
      ttl: $ttl,
      part: ArchivedThreads::class
    );
  }
}
