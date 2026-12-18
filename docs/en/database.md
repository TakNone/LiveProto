# Database

?> Note, The session and information about the peers must be saved somewhere, so here we want to introduce various data saving modes

> [!TIP]
> All databases are driven by the native asynchronous drivers of [Asyncio](https://github.com/TakNone/Asyncio), you do not need `PDO` or any other database extension and a slow query never blocks your updates

> [!TIP]
> You can add the port to the server for all of them ( like : `127.0.0.1:3307` )

## MySQL

MySQL database is currently the most optimal way and I recommend it to you

```php
use Tak\Liveproto\Network\Client;

use Tak\Liveproto\Utils\Settings;

$settings = new Settings();

/* Telegram Settings */
$settings->setApiId(5368212);
$settings->setApiHash('87fb8a7a6dc103f87e2e27a30868ce86');

/* If you want to use MySQL */
$settings->setServer('localhost');
$settings->setUsername('Username');
$settings->setPassword('Password');
$settings->setDatabase('DatabaseName');

$client = new Client('YourSessionName','mysql',$settings);
```

## PostgreSQL

PostgreSQL works the same way as MySQL, the session is kept in a table named after your session

```php
use Tak\Liveproto\Network\Client;

use Tak\Liveproto\Utils\Settings;

$settings = new Settings();

/* Telegram Settings */
$settings->setApiId(5368212);
$settings->setApiHash('87fb8a7a6dc103f87e2e27a30868ce86');

/* If you want to use PostgreSQL */
$settings->setServer('localhost');
$settings->setUsername('Username');
$settings->setPassword('Password');
$settings->setDatabase('DatabaseName');

$client = new Client('YourSessionName','postgresql',$settings);
```

## MongoDB

The session is kept as a single document in a collection named after your session and every peer is a document of its own

?> Username and password are optional here, leave them out if your server does not need authentication

```php
use Tak\Liveproto\Network\Client;

use Tak\Liveproto\Utils\Settings;

$settings = new Settings();

/* Telegram Settings */
$settings->setApiId(5368212);
$settings->setApiHash('87fb8a7a6dc103f87e2e27a30868ce86');

/* If you want to use MongoDB */
$settings->setServer('localhost');
$settings->setUsername('Username');
$settings->setPassword('Password');
$settings->setDatabase('DatabaseName');

$client = new Client('YourSessionName','mongodb',$settings);
```

## Redis

The session is kept in a hash named after your session, very fast but remember to turn on persistence in your Redis server if you do not want to lose the session after a restart

?> Username and password are optional here and the database is the number of the Redis database ( `0` by default )

```php
use Tak\Liveproto\Network\Client;

use Tak\Liveproto\Utils\Settings;

$settings = new Settings();

/* Telegram Settings */
$settings->setApiId(5368212);
$settings->setApiHash('87fb8a7a6dc103f87e2e27a30868ce86');

/* If you want to use Redis */
$settings->setServer('localhost');
$settings->setPassword('Password');
$settings->setDatabase('0');

$client = new Client('YourSessionName','redis',$settings);
```

## SQLite

SQLite database is easy to set up and testing

!> The file is read and written by a pure PHP engine, do not open the same file with another SQLite program while your client is running

```php
use Tak\Liveproto\Network\Client;

use Tak\Liveproto\Utils\Settings;

$settings = new Settings();

/* Telegram Settings */
$settings->setApiId(5368212);
$settings->setApiHash('87fb8a7a6dc103f87e2e27a30868ce86');

$client = new Client('YourSessionName','sqlite',$settings);
```

## String

So in this case, your database is stored as a single string in a file with the extension `.session`, very efficient for a quick start

> [!TIP]
> You can give a file path for the session name here ( like : `./folder/file` )

```php
use Tak\Liveproto\Network\Client;

use Tak\Liveproto\Utils\Settings;

$settings = new Settings();

/* Telegram Settings */
$settings->setApiId(5368212);
$settings->setApiHash('87fb8a7a6dc103f87e2e27a30868ce86');

$client = new Client('YourSessionName','string',$settings);
```

## Text

After launching and logging in, you can get the entire session as a text string and use it instead of the session name and save it wherever you want

```php
use Tak\Liveproto\Network\Client;

use Tak\Liveproto\Utils\Settings;

$settings = new Settings();

/* Telegram Settings */
$settings->setApiId(5368212);
$settings->setApiHash('87fb8a7a6dc103f87e2e27a30868ce86');

$client = new Client('YourSessionName','string',$settings);

/*
 * Your client must be authenticated here
 */
 
if($client->isAuthorized()){

	/* For example, save this string anywhere you want */
	$textString = strval($client);

	/* Then grab the same textString from wherever you saved it and use it */
	$client = new Client($textString,'text',$settings);
}
```

## Memory

If you don't want your session to be stored anywhere other than RAM, this is the right option for you

!> Both session name and storage type **must be set to null**

?> I think this is only useful for [Telegram test servers](en/testservers.md)

```php
use Tak\Liveproto\Network\Client;

use Tak\Liveproto\Utils\Settings;

$settings = new Settings();

/* Telegram Settings */
$settings->setApiId(5368212);
$settings->setApiHash('87fb8a7a6dc103f87e2e27a30868ce86');

$client = new Client(null,null,$settings);
```

### Task List
- [x] Providing infrastructure for adding custom databases by the user
  - [ ] Add it to client settings
- [x] Support for various databases
  - [x] Postgresql
  - [x] SQLite3
  - [x] MongoDB
  - [x] MySQL
  - [x] Redis