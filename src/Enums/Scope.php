<?php

declare(strict_types=1);

namespace DiscordWrapper\Enums;

enum Scope: string
{
  case ACTIVITIES_READ = 'activities.read';
  case ACTIVITIES_WRITE = 'activities.write';
  case APPLICATIONS_BUILDS_READ = 'applications.builds.read';
  case APPLICATIONS_BUILDS_UPLOAD = 'applications.builds.upload';
  case APPLICATIONS_COMMANDS = 'applications.commands';
  case APPLICATIONS_COMMANDS_UPDATE = 'applications.commands.update';
  case APPLICATIONS_COMMANDS_PERMISSIONS_UPDATE = 'applications.commands.permissions.update';
  case APPLICATIONS_ENTITLEMENTS = 'applications.entitlements';
  case APPLICATIONS_STORE_UPDATE = 'applications.store.update';
  case BOT = 'bot';
  case CONNECTIONS = 'connections';
  case DM_CHANNELS_READ = 'dm_channels.read';
  case EMAIL = 'email';
  case GDM_JOIN = 'gdm.join';
  case GUILDS = 'guilds';
  case GUILDS_JOIN = 'guilds.join';
  case GUILDS_MEMBERS_READ = 'guilds.members.read';
  case IDENTIFY = 'identify';
  case MESSAGES_READ = 'messages.read';
  case RELATIONSHIPS_READ = 'relationships.read';
  case ROLE_CONNECTIONS_WRITE = 'role_connections.write';
  case RPC = 'rpc';
  case RPC_ACTIVITIES_WRITE = 'rpc.activities.write';
  case RPC_NOTIFICATIONS_READ = 'rpc.notifications.read';
  case RPC_VOICE_READ = 'rpc.voice.read';
  case RPC_VOICE_WRITE = 'rpc.voice.write';
  case VOICE = 'voice';
  case WEBHOOK_INCOMING = 'webhook.incoming';
  case IDENTIFY_PREMIUM = 'identify.premium';

    // Additional values (not guaranteed by the public API).
  case ACCOUNT_GLOBAL_NAME_UPDATE = 'account.global_name.update';
  case ACTIVITIES_INVITES_WRITE = 'activities.invites.write';
  case APPLICATION_IDENTITIES_WRITE = 'application_identities.write';
  case DM_CHANNELS_MESSAGES_READ = 'dm_channels.messages.read';
  case DM_CHANNELS_MESSAGES_WRITE = 'dm_channels.messages.write';
  case GATEWAY_CONNECT = 'gateway.connect';
  case GUILDS_CHANNELS_READ = 'guilds.channels.read';
  case LOBBIES_WRITE = 'lobbies.write';
  case OPENID = 'openid';
  case PAYMENT_SOURCES_COUNTRY_CODE = 'payment_sources.country_code';
  case PRESENCES_READ = 'presences.read';
  case PRESENCES_WRITE = 'presences.write';
  case RELATIONSHIPS_WRITE = 'relationships.write';
  case RPC_SCREENSHARE_READ = 'rpc.screenshare.read';
  case RPC_SCREENSHARE_WRITE = 'rpc.screenshare.write';
  case RPC_VIDEO_READ = 'rpc.video.read';
  case RPC_VIDEO_WRITE = 'rpc.video.write';
  case SDK_SOCIAL_LAYER_PRESENCE = 'sdk.social_layer_presence';
  case SDK_SOCIAL_LAYER = 'sdk.social_layer';
}
