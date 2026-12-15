# DiscordWrapper

## Example

### REST

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$guild = $api->guild->getGuild(guild_id: 'GUILD_ID')->wait();

print_r($guild);
```

### Builder

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\ListMembersBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$members = $api->guild->listGuildMembers(
  guild_id: 'GUILD_ID',
  params: ListMembersBuilder::new()->limit(100)
)->wait();

print_r($members);
```

Listing guild members requires the `GUILD_MEMBERS` privileged intent.

### Custom request

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Parts\Guild;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$guild = $api->request(
  method: RequestTypes::GET,
  endpoint: 'guilds/GUILD_ID',
  ttl: 0,
  part: Guild::class
)->wait();

print_r($guild);
```

### Raw response

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN', raw: true);

$guild = $api->guild->getGuild(guild_id: 'GUILD_ID')->wait();

print_r($guild);
```

With `raw: true`, JSON responses are returned as associative arrays instead of mapped objects.

### Asynchronous request

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Parts\Guild;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$promise = $api->guild->getGuild(guild_id: 'GUILD_ID')
  ->then(static function (Guild $guild): void {
    print_r($guild);
  });

$promise->wait();
```

`then()` returns a new promise. In a standalone script, call `wait()` on it to ensure the request and callback complete before the script exits.

### Concurrent requests

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use GuzzleHttp\Promise\Utils;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$results = Utils::all([
  'guild' => $api->guild->getGuild(guild_id: 'GUILD_ID'),
  'channels' => $api->guild->getGuildChannels(guild_id: 'GUILD_ID'),
  'roles' => $api->guild->getGuildRoles(guild_id: 'GUILD_ID')
])->wait();

print_r($results);
```

Create all promises before calling `wait()` to allow requests to run concurrently. `Utils::all()` resolves when all requests succeed and rejects if any request fails.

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
