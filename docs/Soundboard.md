### Send Soundboard Sound

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `params` | `SendSoundboardSoundBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Soundboard\SendSoundboardSoundBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->soundboard->sendSoundboardSound(
  channel_id: 'CHANNEL_ID',
  params: SendSoundboardSoundBuilder::new()->soundId('SOUND_ID')
)->wait();

print_r($result);
```

### List Default Soundboard Sounds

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

$result = $api->soundboard->listDefaultSoundboardSounds()->wait();

print_r($result);
```

### List Guild Soundboard Sounds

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

$result = $api->soundboard->listGuildSoundboardSounds(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Get Guild Soundboard Sound

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `sound_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->soundboard->getGuildSoundboardSound(
  guild_id: 'GUILD_ID',
  sound_id: 'SOUND_ID'
)->wait();

print_r($result);
```

### Create Guild Soundboard Sound

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `CreateSoundboardSoundBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Soundboard\CreateSoundboardSoundBuilder;
use DiscordWrapper\Enums\SoundData;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->soundboard->createGuildSoundboardSound(
  guild_id: 'GUILD_ID',
  params: CreateSoundboardSoundBuilder::new()
    ->name('Example sound')
    ->sound(file_get_contents('sound.mp3'), SoundData::MP3)
)->wait();

print_r($result);
```

Provide the referenced local file before running this example.

### Modify Guild Soundboard Sound

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `sound_id` | `string` | Required |
| `params` | `ModifySoundboardSoundBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Soundboard\ModifySoundboardSoundBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->soundboard->modifyGuildSoundboardSound(
  guild_id: 'GUILD_ID',
  sound_id: 'SOUND_ID',
  params: ModifySoundboardSoundBuilder::new()->name('Updated sound')->volume(0.5)
)->wait();

print_r($result);
```

### Delete Guild Soundboard Sound

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `sound_id` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->soundboard->deleteGuildSoundboardSound(
  guild_id: 'GUILD_ID',
  sound_id: 'SOUND_ID'
)->wait();

print_r($result);
```

