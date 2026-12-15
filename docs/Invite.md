### Get Invite

#### Properties

| property | type | default |
|----------|------|---------|
| `code` | `string` | Required |
| `params` | `GetInviteBuilder\|array` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Invite\GetInviteBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->invite->getInvite(
  code: 'CODE',
  params: GetInviteBuilder::new()->withCounts()
)->wait();

print_r($result);
```

### Delete Invite

#### Properties

| property | type | default |
|----------|------|---------|
| `code` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->invite->deleteInvite(code: 'CODE')->wait();

print_r($result);
```

### Get Target Users

#### Properties

| property | type | default |
|----------|------|---------|
| `code` | `string` | Required |
| `ttl` | `int` | `0` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->invite->getTargetUsers(code: 'CODE')->wait();

print_r($result);
```

### Add Target User

#### Properties

| property | type | default |
|----------|------|---------|
| `code` | `string` | Required |
| `user_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->invite->addTargetUser(code: 'CODE', user_id: 'USER_ID')->wait();

print_r($result);
```

### Remove Target User

#### Properties

| property | type | default |
|----------|------|---------|
| `code` | `string` | Required |
| `user_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->invite->removeTargetUser(code: 'CODE', user_id: 'USER_ID')->wait();

print_r($result);
```

### Update Target Users

#### Properties

| property | type | default |
|----------|------|---------|
| `code` | `string` | Required |
| `csv` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->invite->updateTargetUsers(code: 'CODE', csv: 'CSV')->wait();

print_r($result);
```

### Bulk Add Target Users

#### Properties

| property | type | default |
|----------|------|---------|
| `code` | `string` | Required |
| `user_ids` | `array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->invite->bulkAddTargetUsers(code: 'CODE', user_ids: [/* Required fields */])->wait();

print_r($result);
```

Configure the required payload fields before running this example.

### Bulk Delete Target Users

#### Properties

| property | type | default |
|----------|------|---------|
| `code` | `string` | Required |
| `user_ids` | `array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->invite->bulkDeleteTargetUsers(
  code: 'CODE',
  user_ids: [/* Required fields */]
)->wait();

print_r($result);
```

Configure the required payload fields before running this example.

### Get Target Users Job Status

#### Properties

| property | type | default |
|----------|------|---------|
| `code` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->invite->getTargetUsersJobStatus(code: 'CODE')->wait();

print_r($result);
```

