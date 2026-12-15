# DiscordWrapper

## Example

```php
require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Builder\Guild\ListMembersBuilder;
use DiscordWrapper\Parts\Guild;

$api = new DiscordWrapper(token: 'BOT_TOKEN');
```

### REST

```php
$guild = $api->guild->getGuild(guild_id: 'GUILD_ID')->wait();
```

### Builder

```php
$members = $api->guild->listGuildMembers(
  guild_id: 'GUILD_ID',
  params: ListMembersBuilder::new()->limit(100)
)->wait();
```

### Custom request

```php
$guild = $api->request(
  method: RequestTypes::GET,
  endpoint: 'guilds/GUILD_ID',
  ttl: 600,
  part: Guild::class
)->wait();
```

### Raw response

```php
$api = new DiscordApiClient(token: 'BOT_TOKEN', raw: true);

$guild = $api->guild->getGuild(guild_id: 'GUILD_ID')->wait();
```

## All Resources (Wiki)

- [Application](https://github.com/Naneynonn/discord-wrapper/wiki/Application)
- [Audit Log](https://github.com/Naneynonn/discord-wrapper/wiki/Audit-Log)
- [Auto Moderation](https://github.com/Naneynonn/discord-wrapper/wiki/Auto-Moderation)
- [Channel](https://github.com/Naneynonn/discord-wrapper/wiki/Channel)
- [Emoji](https://github.com/Naneynonn/discord-wrapper/wiki/Emoji)
- [Entitlement](https://github.com/Naneynonn/discord-wrapper/wiki/Entitlement)
- [Guild](https://github.com/Naneynonn/discord-wrapper/wiki/Guild)
- [Invite](https://github.com/Naneynonn/discord-wrapper/wiki/Invite)
- [Lobby](https://github.com/Naneynonn/discord-wrapper/wiki/Lobby)
- [Message](https://github.com/Naneynonn/discord-wrapper/wiki/Message)
- [Poll](https://github.com/Naneynonn/discord-wrapper/wiki/Poll)
- [SKU](https://github.com/Naneynonn/discord-wrapper/wiki/SKU)
- [Soundboard](https://github.com/Naneynonn/discord-wrapper/wiki/Soundboard)
- [Stage Instance](https://github.com/Naneynonn/discord-wrapper/wiki/Stage-Instance)
- [Sticker](https://github.com/Naneynonn/discord-wrapper/wiki/Sticker)
- [Subscription](https://github.com/Naneynonn/discord-wrapper/wiki/Subscription)
- [User](https://github.com/Naneynonn/discord-wrapper/wiki/User)
- [Voice](https://github.com/Naneynonn/discord-wrapper/wiki/Voice)
- [Webhook](https://github.com/Naneynonn/discord-wrapper/wiki/Webhook)

## Cache and others

- [Wiki](https://github.com/Naneynonn/discord-wrapper/wiki)
