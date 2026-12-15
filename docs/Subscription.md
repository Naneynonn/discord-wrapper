### List Sku Subscriptions

#### Properties

| property | type | default |
|----------|------|---------|
| `sku_id` | `string` | Required |
| `params` | `ListSubscriptionsBuilder\|array` | `[]` |
| `ttl` | `int` | `0` |
| `access_token` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Subscription\ListSubscriptionsBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->subscription->listSkuSubscriptions(
  sku_id: 'SKU_ID',
  params: ListSubscriptionsBuilder::new()->userId('USER_ID')->limit(25)
)->wait();

print_r($result);
```

### Get Sku Subscription

#### Properties

| property | type | default |
|----------|------|---------|
| `sku_id` | `string` | Required |
| `subscription_id` | `string` | Required |
| `ttl` | `int` | `0` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->subscription->getSkuSubscription(
  sku_id: 'SKU_ID',
  subscription_id: 'SUBSCRIPTION_ID'
)->wait();

print_r($result);
```

