# DiscordWrapper

## Examples

### REST

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$guild = $api->guild->getGuild(guild_id: 'GUILD_ID')->wait();

print_r($guild);
```

### Error handling

By default, Discord API client errors are returned as strongly
typed `DiscordError` objects containing:

- `status` — HTTP status code.
- `code` — Discord error code.
- `message` — Error message.
- `errors` — Additional validation errors.

Typed response objects support `isError()` and `isSuccess()`
without additional result wrappers.

For methods returning arrays or other non-object results,
use `instanceof DiscordError` when raw mode is disabled.

With `raw: true`, Discord API errors are returned as their
original associative arrays.

Transport failures, server errors and malformed responses
continue to throw exceptions.

API error responses are not cached.

### Builder

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\ListMembersBuilder;
use DiscordWrapper\Parts\DiscordError;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$members = $api->guild->listGuildMembers(guild_id: 'GUILD_ID', params: ListMembersBuilder::new()->limit(100))->wait();

if ($members instanceof DiscordError) {
  echo $members->message;
  return;
}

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

With `raw: true`, successful JSON responses and Discord API
errors are returned as associative arrays instead of mapped objects.

### Asynchronous request

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Parts\{DiscordError, Guild};

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$promise = $api->guild->getGuild(guild_id: 'GUILD_ID')
  ->then(static function (Guild|DiscordError $guild): void {
    if ($guild->isError()) {
      echo $guild->message;
      return;
    }

    print_r($guild);
  })
  ->otherwise(static function (Throwable $e): void {
    echo $e->getMessage();
  });

$promise->wait();
```

Discord API errors are handled by `then()`, while rejected
promises can be handled by `otherwise()`.

In a standalone script, call `wait()` to ensure the request
and its callbacks complete before the script exits.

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

Create all promises before calling `wait()` to allow requests
to run concurrently.

`Utils::all()` resolves when all promises are fulfilled,
including `DiscordError` results, and rejects if any promise
is rejected.