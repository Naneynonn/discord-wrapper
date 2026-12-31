<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Builder\User\{ModifyCurrentUserBuilder, GetCurrentUserGuildsBuilder, CreateGroupDMBuilder, ApplicationRoleConnectionBuilder};
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Http\Request;
use DiscordWrapper\Parts\{ApplicationRoleConnection, Channel, Connection, GuildMember, PartialGuild, Token, User as PartsUser};

use GuzzleHttp\Promise\PromiseInterface;

final readonly class User extends AbstractRest
{
  public function getCurrentUser(int $ttl = 600, string|Token|null $access_token = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: 'users/@me',
      options: ['headers' => Request::withBearer(access_token: $access_token)],
      ttl: $ttl,
      part: PartsUser::class
    );
  }

  public function getUser(string $user_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "users/{$user_id}",
      ttl: $ttl,
      part: PartsUser::class
    );
  }

  public function modifyCurrentUser(ModifyCurrentUserBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: 'users/@me',
      options: ['json' => $params ?: new \stdClass()],
      part: PartsUser::class
    );
  }

  public function getCurrentUserGuilds(GetCurrentUserGuildsBuilder|array $params = [], int $ttl = 600, string|Token|null $access_token = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: 'users/@me/guilds',
      options: [
        'query' => $params,
        'headers' => Request::withBearer(access_token: $access_token)
      ],
      ttl: $ttl,
      part: PartialGuild::class,
      many: true
    );
  }

  public function getCurrentUserGuildMember(string $guild_id, Token|string $access_token, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "users/@me/guilds/{$guild_id}/member",
      options: ['headers' => Request::withBearer(access_token: $access_token)],
      ttl: $ttl,
      part: GuildMember::class
    );
  }

  public function leaveGuild(string $guild_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "users/@me/guilds/{$guild_id}"
    );
  }

  public function createDM(string|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : ['recipient_id' => $params];

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: 'users/@me/channels',
      options: ['json' => $params],
      part: Channel::class
    );
  }

  public function createGroupDM(CreateGroupDMBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: 'users/@me/channels',
      options: ['json' => $params],
      part: Channel::class
    );
  }

  public function getCurrentUserConnections(Token|string $access_token, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: 'users/@me/connections',
      options: ['headers' => Request::withBearer(access_token: $access_token)],
      ttl: $ttl,
      part: Connection::class,
      many: true
    );
  }

  public function getCurrentUserApplicationRoleConnection(string $application_id, Token|string $access_token, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "users/@me/applications/{$application_id}/role-connection",
      options: ['headers' => Request::withBearer(access_token: $access_token)],
      ttl: $ttl,
      part: ApplicationRoleConnection::class
    );
  }

  public function updateCurrentUserApplicationRoleConnection(string $application_id, Token|string $access_token, ApplicationRoleConnectionBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "users/@me/applications/{$application_id}/role-connection",
      options: [
        'json' => $params ?: new \stdClass(),
        'headers' => Request::withBearer(access_token: $access_token)
      ],
      part: ApplicationRoleConnection::class
    );
  }

  public function deleteCurrentUserApplicationRoleConnection(string $application_id, Token|string $access_token): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "users/@me/applications/{$application_id}/role-connection",
      options: ['headers' => Request::withBearer(access_token: $access_token)]
    );
  }
}
