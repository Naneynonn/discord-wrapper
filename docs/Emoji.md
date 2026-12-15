### List Guild Emojis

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

$result = $api->emoji->listGuildEmojis(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Get Guild Emoji

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `emoji_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->emoji->getGuildEmoji(guild_id: 'GUILD_ID', emoji_id: 'EMOJI_ID')->wait();

print_r($result);
```

### Create Guild Emoji

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `CreateEmojiBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Emoji\CreateEmojiBuilder;
use DiscordWrapper\Enums\ImageData;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->emoji->createGuildEmoji(
  guild_id: 'GUILD_ID',
  params: CreateEmojiBuilder::new()
    ->name('example_emoji')
    ->image(file_get_contents('emoji.png'), ImageData::PNG)
)->wait();

print_r($result);
```

Provide the referenced local file before running this example.

### Modify Guild Emoji

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `emoji_id` | `string` | Required |
| `params` | `ModifyEmojiBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Emoji\ModifyEmojiBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->emoji->modifyGuildEmoji(
  guild_id: 'GUILD_ID',
  emoji_id: 'EMOJI_ID',
  params: ModifyEmojiBuilder::new()->name('updated_emoji')
)->wait();

print_r($result);
```

### Delete Guild Emoji

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `emoji_id` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->emoji->deleteGuildEmoji(guild_id: 'GUILD_ID', emoji_id: 'EMOJI_ID')->wait();

print_r($result);
```

### List Application Emojis

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->emoji->listApplicationEmojis(application_id: 'APPLICATION_ID')->wait();

print_r($result);
```

### Get Application Emoji

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `emoji_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->emoji->getApplicationEmoji(
  application_id: 'APPLICATION_ID',
  emoji_id: 'EMOJI_ID'
)->wait();

print_r($result);
```

### Create Application Emoji

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `params` | `CreateEmojiBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Emoji\CreateEmojiBuilder;
use DiscordWrapper\Enums\ImageData;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->emoji->createApplicationEmoji(
  application_id: 'APPLICATION_ID',
  params: CreateEmojiBuilder::new()
    ->name('example_emoji')
    ->image(file_get_contents('emoji.png'), ImageData::PNG)
)->wait();

print_r($result);
```

Provide the referenced local file before running this example.

### Modify Application Emoji

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `emoji_id` | `string` | Required |
| `params` | `array\|string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->emoji->modifyApplicationEmoji(
  application_id: 'APPLICATION_ID',
  emoji_id: 'EMOJI_ID',
  params: ['name' => 'updated_emoji']
)->wait();

print_r($result);
```

### Delete Application Emoji

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `emoji_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->emoji->deleteApplicationEmoji(
  application_id: 'APPLICATION_ID',
  emoji_id: 'EMOJI_ID'
)->wait();

print_r($result);
```

