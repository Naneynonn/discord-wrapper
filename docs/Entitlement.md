### List Entitlements

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `params` | `ListEntitlementsBuilder\|array` | `[]` |
| `ttl` | `int` | `0` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Entitlement\ListEntitlementsBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->entitlement->listEntitlements(
  application_id: 'APPLICATION_ID',
  params: ListEntitlementsBuilder::new()->limit(25)
)->wait();

print_r($result);
```

### Get Entitlement

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `entitlement_id` | `string` | Required |
| `ttl` | `int` | `0` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->entitlement->getEntitlement(
  application_id: 'APPLICATION_ID',
  entitlement_id: 'ENTITLEMENT_ID'
)->wait();

print_r($result);
```

### Consume Entitlement

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `entitlement_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->entitlement->consumeEntitlement(
  application_id: 'APPLICATION_ID',
  entitlement_id: 'ENTITLEMENT_ID'
)->wait();

print_r($result);
```

### Create Test Entitlement

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `params` | `CreateTestEntitlementBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Entitlement\CreateTestEntitlementBuilder;
use DiscordWrapper\Enums\EntitlementOwnerType;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->entitlement->createTestEntitlement(
  application_id: 'APPLICATION_ID',
  params: CreateTestEntitlementBuilder::new()
    ->skuId('SKU_ID')
    ->ownerId('USER_ID')
    ->ownerType(EntitlementOwnerType::USER)
)->wait();

print_r($result);
```

### Delete Test Entitlement

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `entitlement_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->entitlement->deleteTestEntitlement(
  application_id: 'APPLICATION_ID',
  entitlement_id: 'ENTITLEMENT_ID'
)->wait();

print_r($result);
```

