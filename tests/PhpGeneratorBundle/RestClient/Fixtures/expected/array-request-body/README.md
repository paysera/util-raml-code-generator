
## vendor-array-request-body-client

Provides methods to manipulate `ArrayRequestBodyClient` API.
It automatically authenticates all requests and maps required data structure for you.

#### Usage

This library provides `ClientFactory` class, which you should use to get the API client itself:

```php
use Paysera\Test\ArrayRequestBodyClient\ClientFactory;

$clientFactory = new ClientFactory([
    'base_url' => 'https://example.com/array-request-body/rest/v1/', // optional, in case you need a custom one.
    'mac' => [                                          // use this, if API requires Mac authentication.
        'mac_id' => 'my-mac-id',
        'mac_secret' => 'my-mac-secret',
    ],
    'basic' => [                                        // use this, if API requires Basic authentication.
        'username' => 'username',
        'password' => 'password',
    ],
    'oauth' => [                                        // use this, if API requires OAuth v2 authentication.
        'token' => [
            'access_token' => 'my-access-token',
            'refresh_token' => 'my-refresh-token',
        ],
    ],
    // other configuration options, if needed
]);

$arrayRequestBodyClient = $clientFactory->getArrayRequestBodyClient();
```

Please use only one authentication mechanism, provided by `Vendor`.

Now, that you have instance of `ArrayRequestBodyClient`, you can use following methods
### Methods

    
Replace item tags


```php
use Paysera\Test\ArrayRequestBodyClient\Entity as Entities;

$tagList = [new Entities\Tag()];

    
$arrayRequestBodyClient->updateItemTag($id, $tagList);
```
---


Create items


```php
use Paysera\Test\ArrayRequestBodyClient\Entity as Entities;

$itemList = [new Entities\Item()];

    
$result = $arrayRequestBodyClient->createItem($itemList);
```
---

    
Replace prices, library item types are not supported yet


```php

$arrayRequestBodyClient->updatePrice();
```
---

    
Import item names


```php

$arrayRequestBodyClient->createImport();
```
---

