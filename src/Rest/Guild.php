<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Builder\Channel\ChannelBuilder;
use DiscordWrapper\Builder\Guild\{AddMemberBuilder, BulkBanBuilder, ChannelPositionsBuilder, CurrentMemberBuilder, GuildBuilder, IncidentActionsBuilder, ListBansBuilder, ListMembersBuilder, MemberBuilder, MessageSearchBuilder, OnboardingBuilder, PruneBuilder, RoleBuilder, RolePositionsBuilder, ScheduledEventBuilder, ScheduledEventUsersBuilder, SearchMembersBuilder, TemplateBuilder, WelcomeScreenBuilder, WidgetBuilder};
use DiscordWrapper\Builder\Voice\VoiceStateBuilder;
use DiscordWrapper\Enums\GuildWidgetStyle;
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Http\Request;
use DiscordWrapper\Parts\Guild as PartsGuild;
use DiscordWrapper\Parts\{ActiveThreads, BulkGuildBan, Channel, GuildBan, GuildMember, GuildMessageSearch, GuildOnboarding, GuildPermissions, GuildPreview, GuildScheduledEvent, GuildScheduledEventUser, GuildTemplate, IncidentsData, Integration, Invite, PruneCount, Role, VanityInvite, VoiceRegion, VoiceState, WelcomeScreen, Widget, WidgetSettings};

use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Query;

final readonly class Guild extends AbstractRest
{
  public function getGuild(string $guild_id, bool|array $params = [], int $ttl = 600): PromiseInterface
  {
    $params = is_array($params) ? $params : ['with_counts' => $params];

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}",
      options: ['query' => $params],
      ttl: $ttl,
      part: PartsGuild::class
    );
  }

  public function getGuildPreview(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/preview",
      ttl: $ttl,
      part: GuildPreview::class
    );
  }

  public function modifyGuild(string $guild_id, GuildBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}",
      options: [
        'json' => $params ?: new \stdClass(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: PartsGuild::class
    );
  }

  public function getGuildChannels(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/channels",
      ttl: $ttl,
      part: Channel::class,
      many: true
    );
  }

  public function createGuildChannel(string $guild_id, ChannelBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->getForCreate();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "guilds/{$guild_id}/channels",
      options: [
        'json' => $params,
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: Channel::class
    );
  }

  public function modifyGuildChannelPositions(string $guild_id, ChannelPositionsBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}/channels",
      options: [
        'json' => $params,
        'headers' => Request::withAuditLogReason(reason: $reason)
      ]
    );
  }

  public function listActiveGuildThreads(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/threads/active",
      ttl: $ttl,
      part: ActiveThreads::class
    );
  }

  public function getGuildMember(string $guild_id, string $user_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/members/{$user_id}",
      ttl: $ttl,
      part: GuildMember::class
    );
  }

  public function listGuildMembers(string $guild_id, ListMembersBuilder|array $params = [], int $ttl = 600): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/members",
      options: ['query' => $params],
      ttl: $ttl,
      part: GuildMember::class,
      many: true
    );
  }

  public function searchGuildMembers(string $guild_id, SearchMembersBuilder|array $params, int $ttl = 600): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/members/search",
      options: ['query' => $params],
      ttl: $ttl,
      part: GuildMember::class,
      many: true
    );
  }

  public function getGuildMemberPermissions(string $guild_id, string $user_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/permissions/member/{$user_id}",
      ttl: $ttl,
      part: GuildPermissions::class
    );
  }

  public function addGuildMember(string $guild_id, string $user_id, AddMemberBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "guilds/{$guild_id}/members/{$user_id}",
      options: ['json' => $params],
      part: GuildMember::class,
      allowEmpty: true
    );
  }

  public function modifyGuildMember(string $guild_id, string $user_id, MemberBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}/members/{$user_id}",
      options: [
        'json' => $params ?: new \stdClass(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: GuildMember::class
    );
  }

  public function modifyCurrentMember(string $guild_id, CurrentMemberBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}/members/@me",
      options: [
        'json' => $params ?: new \stdClass(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: GuildMember::class
    );
  }

  public function addGuildMemberRole(string $guild_id, string $user_id, string $role_id, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "guilds/{$guild_id}/members/{$user_id}/roles/{$role_id}",
      options: ['headers' => Request::withAuditLogReason(reason: $reason)]
    );
  }

  public function removeGuildMemberRole(string $guild_id, string $user_id, string $role_id, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "guilds/{$guild_id}/members/{$user_id}/roles/{$role_id}",
      options: ['headers' => Request::withAuditLogReason(reason: $reason)]
    );
  }

  public function removeGuildMember(string $guild_id, string $user_id, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "guilds/{$guild_id}/members/{$user_id}",
      options: ['headers' => Request::withAuditLogReason(reason: $reason)]
    );
  }

  public function getGuildBans(string $guild_id, ListBansBuilder|array $params = [], int $ttl = 600): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/bans",
      options: ['query' => $params],
      ttl: $ttl,
      part: GuildBan::class,
      many: true
    );
  }

  public function getGuildBan(string $guild_id, string $user_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/bans/{$user_id}",
      ttl: $ttl,
      part: GuildBan::class
    );
  }

  public function createGuildBan(string $guild_id, string $user_id, int|array $params = [], ?string $reason = null): PromiseInterface
  {
    if (is_int($params) && ($params < 0 || $params > 604800)) {
      throw new \InvalidArgumentException('Invalid delete_message_seconds');
    }

    $params = is_array($params) ? $params : ['delete_message_seconds' => $params];

    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "guilds/{$guild_id}/bans/{$user_id}",
      options: [
        'json' => $params === [] ? new \stdClass() : $params,
        'headers' => Request::withAuditLogReason(reason: $reason)
      ]
    );
  }

  public function removeGuildBan(string $guild_id, string $user_id, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "guilds/{$guild_id}/bans/{$user_id}",
      options: ['headers' => Request::withAuditLogReason(reason: $reason)]
    );
  }

  public function bulkGuildBan(string $guild_id, BulkBanBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "guilds/{$guild_id}/bulk-ban",
      options: [
        'json' => $params,
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: BulkGuildBan::class
    );
  }

  public function getGuildRoles(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/roles",
      ttl: $ttl,
      part: Role::class,
      many: true
    );
  }

  public function getGuildRole(string $guild_id, string $role_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/roles/{$role_id}",
      ttl: $ttl,
      part: Role::class
    );
  }

  public function getGuildRolePermissions(string $guild_id, string $role_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/permissions/role/{$role_id}",
      ttl: $ttl,
      part: GuildPermissions::class
    );
  }

  /** @return PromiseInterface Resolves to array<int|string, int>. */
  public function getGuildRoleMemberCounts(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/roles/member-counts",
      ttl: $ttl
    );
  }

  public function createGuildRole(string $guild_id, RoleBuilder|array $params = [], ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "guilds/{$guild_id}/roles",
      options: [
        'json' => $params === [] ? new \stdClass() : $params,
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: Role::class
    );
  }

  public function modifyGuildRolePositions(string $guild_id, RolePositionsBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}/roles",
      options: [
        'json' => $params,
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: Role::class,
      many: true
    );
  }

  public function modifyGuildRole(string $guild_id, string $role_id, RoleBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}/roles/{$role_id}",
      options: [
        'json' => $params ?: new \stdClass(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: Role::class
    );
  }

  public function deleteGuildRole(string $guild_id, string $role_id, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "guilds/{$guild_id}/roles/{$role_id}",
      options: ['headers' => Request::withAuditLogReason(reason: $reason)]
    );
  }

  public function getGuildPruneCount(string $guild_id, PruneBuilder|array $params = [], int $ttl = 600): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->getForCount();

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/prune",
      options: ['query' => $params],
      ttl: $ttl,
      part: PruneCount::class
    );
  }

  public function beginGuildPrune(string $guild_id, PruneBuilder|array $params = [], ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "guilds/{$guild_id}/prune",
      options: [
        'json' => $params === [] ? new \stdClass() : $params,
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: PruneCount::class
    );
  }

  public function getGuildVoiceRegions(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/regions",
      ttl: $ttl,
      part: VoiceRegion::class,
      many: true
    );
  }

  public function getGuildInvites(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/invites",
      ttl: $ttl,
      part: Invite::class,
      many: true
    );
  }

  public function getGuildIntegrations(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/integrations",
      ttl: $ttl,
      part: Integration::class,
      many: true
    );
  }

  public function deleteGuildIntegration(string $guild_id, string $integration_id, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "guilds/{$guild_id}/integrations/{$integration_id}",
      options: ['headers' => Request::withAuditLogReason(reason: $reason)]
    );
  }

  public function getGuildWidgetSettings(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/widget",
      ttl: $ttl,
      part: WidgetSettings::class
    );
  }

  public function modifyGuildWidget(string $guild_id, WidgetBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}/widget",
      options: [
        'json' => $params ?: new \stdClass(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: WidgetSettings::class
    );
  }

  public function getGuildWidget(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/widget.json",
      ttl: $ttl,
      part: Widget::class
    );
  }

  public function getGuildVanityURL(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/vanity-url",
      ttl: $ttl,
      part: VanityInvite::class
    );
  }

  /** @return PromiseInterface Resolves to PNG bytes; requires binary response support. */
  public function getGuildWidgetImage(string $guild_id, GuildWidgetStyle|array $params = []): PromiseInterface
  {
    $params = is_array($params) ? $params : ['style' => $params->value];

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/widget.png",
      options: ['query' => $params],
      ttl: 0
    );
  }

  public function getGuildWelcomeScreen(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/welcome-screen",
      ttl: $ttl,
      part: WelcomeScreen::class
    );
  }

  public function modifyGuildWelcomeScreen(string $guild_id, WelcomeScreenBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}/welcome-screen",
      options: [
        'json' => $params ?: new \stdClass(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: WelcomeScreen::class
    );
  }

  public function getGuildOnboarding(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/onboarding",
      ttl: $ttl,
      part: GuildOnboarding::class
    );
  }

  public function modifyGuildOnboarding(string $guild_id, OnboardingBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "guilds/{$guild_id}/onboarding",
      options: [
        'json' => $params ?: new \stdClass(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: GuildOnboarding::class
    );
  }

  public function modifyGuildIncidentActions(string $guild_id, IncidentActionsBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "guilds/{$guild_id}/incident-actions",
      options: ['json' => $params ?: new \stdClass()],
      part: IncidentsData::class
    );
  }

  public function getCurrentUserVoiceState(string $guild_id, int $ttl = 0): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/voice-states/@me",
      ttl: $ttl,
      part: VoiceState::class
    );
  }

  public function getUserVoiceState(string $guild_id, string $user_id, int $ttl = 0): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/voice-states/{$user_id}",
      ttl: $ttl,
      part: VoiceState::class
    );
  }

  public function modifyCurrentUserVoiceState(string $guild_id, VoiceStateBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}/voice-states/@me",
      options: ['json' => $params ?: new \stdClass()]
    );
  }

  public function modifyUserVoiceState(string $guild_id, string $user_id, VoiceStateBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->getForUser();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}/voice-states/{$user_id}",
      options: ['json' => $params ?: new \stdClass()]
    );
  }

  public function listScheduledEventsForGuild(string $guild_id, bool|array $params = [], int $ttl = 600): PromiseInterface
  {
    $params = is_array($params) ? $params : ['with_user_count' => $params];

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/scheduled-events",
      options: ['query' => $params],
      ttl: $ttl,
      part: GuildScheduledEvent::class,
      many: true
    );
  }

  public function createGuildScheduledEvent(string $guild_id, ScheduledEventBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->getForCreate();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "guilds/{$guild_id}/scheduled-events",
      options: [
        'json' => $params,
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: GuildScheduledEvent::class
    );
  }

  public function getGuildScheduledEvent(string $guild_id, string $event_id, bool|array $params = [], int $ttl = 600): PromiseInterface
  {
    $params = is_array($params) ? $params : ['with_user_count' => $params];

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/scheduled-events/{$event_id}",
      options: ['query' => $params],
      ttl: $ttl,
      part: GuildScheduledEvent::class
    );
  }

  public function modifyGuildScheduledEvent(string $guild_id, string $event_id, ScheduledEventBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}/scheduled-events/{$event_id}",
      options: [
        'json' => $params ?: new \stdClass(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: GuildScheduledEvent::class
    );
  }

  public function deleteGuildScheduledEvent(string $guild_id, string $event_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "guilds/{$guild_id}/scheduled-events/{$event_id}"
    );
  }

  public function getGuildScheduledEventUsers(string $guild_id, string $event_id, ScheduledEventUsersBuilder|array $params = [], int $ttl = 600): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/scheduled-events/{$event_id}/users",
      options: ['query' => $params],
      ttl: $ttl,
      part: GuildScheduledEventUser::class,
      many: true
    );
  }

  public function getGuildTemplate(string $code, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/templates/{$code}",
      ttl: $ttl,
      part: GuildTemplate::class
    );
  }

  public function getGuildTemplates(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/templates",
      ttl: $ttl,
      part: GuildTemplate::class,
      many: true
    );
  }

  public function createGuildTemplate(string $guild_id, TemplateBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->getForCreate();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "guilds/{$guild_id}/templates",
      options: ['json' => $params],
      part: GuildTemplate::class
    );
  }

  public function syncGuildTemplate(string $guild_id, string $code): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "guilds/{$guild_id}/templates/{$code}",
      part: GuildTemplate::class
    );
  }

  public function modifyGuildTemplate(string $guild_id, string $code, TemplateBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}/templates/{$code}",
      options: ['json' => $params ?: new \stdClass()],
      part: GuildTemplate::class
    );
  }

  public function deleteGuildTemplate(string $guild_id, string $code): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "guilds/{$guild_id}/templates/{$code}",
      part: GuildTemplate::class
    );
  }

  public function searchGuildMessages(string $guild_id, MessageSearchBuilder|array $params = []): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/messages/search",
      options: ['query' => Query::build(params: $params)],
      ttl: 0,
      part: GuildMessageSearch::class
    );
  }
}
