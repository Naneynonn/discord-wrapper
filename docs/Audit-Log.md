### Get Guild Audit Log

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `AuditLogBuilder\|array` | `[]` |
| `ttl` | `int` | `0` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Audit\AuditLogBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->audit->getGuildAuditLog(
  guild_id: 'GUILD_ID',
  params: AuditLogBuilder::new()->limit(25)
)->wait();

print_r($result);
```

