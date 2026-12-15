### List Skus

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `params` | `ListSkusBuilder\|array` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Sku\ListSkusBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->sku->listSkus(
  application_id: 'APPLICATION_ID',
  params: ListSkusBuilder::new()->countryCode('US')->localize()
)->wait();

print_r($result);
```

Additional parameters (not guaranteed by the public API).

