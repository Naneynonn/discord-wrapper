### List Voice Regions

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

$result = $api->voice->listVoiceRegions()->wait();

print_r($result);
```

### Get Current User Voice State

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `ttl` | `int` | `0` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->voice->getCurrentUserVoiceState(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Get User Voice State

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `user_id` | `string` | Required |
| `ttl` | `int` | `0` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->voice->getUserVoiceState(guild_id: 'GUILD_ID', user_id: 'USER_ID')->wait();

print_r($result);
```

### Modify Current User Voice State

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `VoiceStateBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Voice\VoiceStateBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->voice->modifyCurrentUserVoiceState(
  guild_id: 'GUILD_ID',
  params: VoiceStateBuilder::new()->channelId('STAGE_CHANNEL_ID')->suppress(false)
)->wait();

print_r($result);
```

### Modify User Voice State

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `user_id` | `string` | Required |
| `params` | `VoiceStateBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Voice\VoiceStateBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->voice->modifyUserVoiceState(
  guild_id: 'GUILD_ID',
  user_id: 'USER_ID',
  params: VoiceStateBuilder::new()->channelId('STAGE_CHANNEL_ID')->suppress(false)
)->wait();

print_r($result);
```

