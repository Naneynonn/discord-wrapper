### Get Sticker

#### Properties

| property | type | default |
|----------|------|---------|
| `sticker_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->sticker->getSticker(sticker_id: 'STICKER_ID')->wait();

print_r($result);
```

### List Sticker Packs

#### Properties

| property | type | default |
|----------|------|---------|
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->sticker->listStickerPacks()->wait();

print_r($result);
```

### Get Sticker Pack

#### Properties

| property | type | default |
|----------|------|---------|
| `pack_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->sticker->getStickerPack(pack_id: 'PACK_ID')->wait();

print_r($result);
```

### List Guild Stickers

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->sticker->listGuildStickers(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Get Guild Sticker

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `sticker_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->sticker->getGuildSticker(guild_id: 'GUILD_ID', sticker_id: 'STICKER_ID')->wait();

print_r($result);
```

### Create Guild Sticker

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `CreateStickerBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Sticker\CreateStickerBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->sticker->createGuildSticker(
  guild_id: 'GUILD_ID',
  params: CreateStickerBuilder::new()
    ->name('Example sticker')
    ->description('Example sticker')
    ->tags('😀')
    ->file('sticker.png', file_get_contents('sticker.png'))
)->wait();

print_r($result);
```

Provide the referenced local file before running this example.

### Modify Guild Sticker

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `sticker_id` | `string` | Required |
| `params` | `ModifyStickerBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Sticker\ModifyStickerBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->sticker->modifyGuildSticker(
  guild_id: 'GUILD_ID',
  sticker_id: 'STICKER_ID',
  params: ModifyStickerBuilder::new()->name('Updated sticker')->description('Updated description')
)->wait();

print_r($result);
```

### Delete Guild Sticker

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `sticker_id` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->sticker->deleteGuildSticker(guild_id: 'GUILD_ID', sticker_id: 'STICKER_ID')->wait();

print_r($result);
```

