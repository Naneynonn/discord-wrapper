<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Builder\Lobby\{LobbyBuilder, CreateOrJoinLobbyBuilder, LobbyMemberBuilder, BulkLobbyMembersBuilder, LobbyMessageBuilder, ModerationMetadataBuilder};
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Http\Request;
use DiscordWrapper\Parts\{Lobby as PartsLobby, LobbyMember, LobbyMessage, LobbyInvite, Token};

use GuzzleHttp\Promise\PromiseInterface;

use InvalidArgumentException;

final readonly class Lobby extends AbstractRest
{
  public function createLobby(LobbyBuilder|array $params = []): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: 'lobbies',
      options: ['json' => $params ?: new \stdClass()],
      part: PartsLobby::class
    );
  }

  public function createOrJoinLobby(Token|string $access_token, CreateOrJoinLobbyBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: 'lobbies',
      options: [
        'json' => $params,
        'headers' => Request::withBearer(access_token: $access_token)
      ],
      part: PartsLobby::class
    );
  }

  public function getLobby(string $lobby_id, int $ttl = 0): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "lobbies/{$lobby_id}",
      ttl: $ttl,
      part: PartsLobby::class
    );
  }

  public function modifyLobby(string $lobby_id, LobbyBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "lobbies/{$lobby_id}",
      options: ['json' => $params ?: new \stdClass()],
      part: PartsLobby::class
    );
  }

  public function deleteLobby(string $lobby_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "lobbies/{$lobby_id}"
    );
  }

  public function addLobbyMember(string $lobby_id, string $user_id, LobbyMemberBuilder|array $params = []): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "lobbies/{$lobby_id}/members/{$user_id}",
      options: ['json' => $params ?: new \stdClass()],
      part: LobbyMember::class
    );
  }

  public function bulkUpdateLobbyMembers(string $lobby_id, BulkLobbyMembersBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "lobbies/{$lobby_id}/members/bulk",
      options: ['json' => $params],
      part: LobbyMember::class,
      many: true
    );
  }

  public function removeLobbyMember(string $lobby_id, string $user_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "lobbies/{$lobby_id}/members/{$user_id}"
    );
  }

  public function leaveLobby(string $lobby_id, Token|string $access_token): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "lobbies/{$lobby_id}/members/@me",
      options: ['headers' => Request::withBearer(access_token: $access_token)]
    );
  }

  public function linkChannelToLobby(string $lobby_id, string $channel_id, Token|string $access_token): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "lobbies/{$lobby_id}/channel-linking",
      options: [
        'json' => ['channel_id' => $channel_id],
        'headers' => Request::withBearer(access_token: $access_token)
      ],
      part: PartsLobby::class
    );
  }

  public function unlinkChannelFromLobby(string $lobby_id, Token|string $access_token): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "lobbies/{$lobby_id}/channel-linking",
      options: ['headers' => Request::withBearer(access_token: $access_token)],
      part: PartsLobby::class
    );
  }

  public function sendLobbyMessage(string $lobby_id, Token|string $access_token, LobbyMessageBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "lobbies/{$lobby_id}/messages",
      options: [
        'json' => $params,
        'headers' => Request::withBearer(access_token: $access_token)
      ],
      part: LobbyMessage::class
    );
  }

  public function getLobbyMessages(string $lobby_id, Token|string $access_token, int|array $params = [], int $ttl = 0): PromiseInterface
  {
    if (is_int($params)) {
      if ($params < 1 || $params > 200) {
        throw new InvalidArgumentException('Message limit must be between 1 and 200');
      }

      $params = ['limit' => $params];
    }

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "lobbies/{$lobby_id}/messages",
      options: [
        'query' => $params,
        'headers' => Request::withBearer(access_token: $access_token)
      ],
      ttl: $ttl,
      part: LobbyMessage::class,
      many: true
    );
  }

  public function updateLobbyMessageModerationMetadata(string $lobby_id, string $message_id, ModerationMetadataBuilder|array $params): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PUT,
      endpoint: "lobbies/{$lobby_id}/messages/{$message_id}/moderation-metadata",
      options: ['json' => (object) $params]
    );
  }

  public function createLobbyChannelInviteForSelf(string $lobby_id, Token|string $access_token): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "lobbies/{$lobby_id}/members/@me/invites",
      options: ['headers' => Request::withBearer(access_token: $access_token)],
      part: LobbyInvite::class
    );
  }

  public function createLobbyChannelInviteForUser(string $lobby_id, string $user_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "lobbies/{$lobby_id}/members/{$user_id}/invites",
      part: LobbyInvite::class
    );
  }
}
