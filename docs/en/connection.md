# Connection

> Here we want to explain what <mark>LiveProto</mark> does when the network is not on its best behavior

---

## Reconnection

When the connection is lost ( reset , unexpected EOF , timeout , a proxy that went away ... ) the client does not stop , it does these steps by itself

- The broken socket is closed and a new one is opened with the same settings and the same proxy
- The first retry is immediate , the next ones wait `0.5` , `1` , `2` ... seconds up to `RECONNECT_MAX_DELAY` , with a little randomness so that many clients do not come back at the same moment
- The MTProto session , the auth key and the authorization stay the same , you do not log in again
- `initConnection` is sent again and , when you receive updates , the missed updates are fetched with `getDifference`

?> The main connection reconnects right away , the extra connections of media and other data centers reconnect when the next request needs them , the same happens for the main connection with `$settings->setAutoReconnect(false)`

## Pending requests

A request that was waiting for its answer when the connection died is not lost and is not executed twice

- It is sent again in the same session with the same message id , Telegram answers a message id it has already seen with the stored answer instead of running it again
- A request you send while the client is offline waits in the queue and is sent after the reconnect
- A request that has been waiting for more than about `4.5` minutes can not be repeated safely any more , it fails with a `NetworkError` and it is your choice to send it again
- When you close the client , everything that is still waiting fails with a `NetworkError`

```php
use Tak\Liveproto\Errors\NetworkError;

try {
	$client->messages->sendMessage(peer : $peer,message : 'Hello',random_id : $random_id);
} catch(NetworkError $error){
	if($error->recoverable):
		/* The network is the problem , it is fine to try again later */
	else:
		/* The settings are the problem , like a wrong proxy password */
	endif;
}
```

!> If you want to cap the waiting time of one request , pass `timeout` to it , like `$client->help->getConfig(timeout : 10)`

## Stalled connections

A connection can look open while nothing passes through it , so the client checks it

- When nothing is received for `PING_INTERVAL` seconds a ping is sent
- When the answer does not arrive in `15` seconds the connection is replaced and the pending requests are sent again
- A packet that stops in the middle for `READ_TIMEOUT` seconds is treated the same way
- A packet that fails the checks of MTProto ( wrong auth key , wrong message key , wrong checksum ) is not processed and the connection is replaced

## Errors

| Error | When | What the client does |
|------------|------------|------------|
| `NetworkError` with `recoverable` = `true` | Reset , EOF , timeout , unreachable server or proxy | Reconnects and resends , you only see it when it gives up |
| `NetworkError` with `recoverable` = `false` | Wrong proxy credentials , wrong proxy type , closed client | Fails the pending requests at once and retries slowly |
| `TransportError` | Telegram answered with a transport code like `404` or `429` | Reconnects with a longer delay , fails the pending requests after `3` in a row |
| `RpcError` | Telegram answered your request with an error | Nothing , the connection is fine |

- `$client->connect()` throws when the first connection can not be made after `CONNECT_ATTEMPTS` tries , so a wrong proxy does not leave your script hanging
- Nothing of the above stops the event loop , an error of the transport is delivered to the request that was waiting for it

## Filtered networks

A `http` , `socks4` or `socks5` proxy receives the address of Telegram unencrypted , a filter between you and the proxy can read it and answer in the place of the proxy

- With a `http` proxy the filter answers `302` with the address of its block page like `http://10.10.34.35:80` , it matches the `Host` header of the request
- The client asks the proxy once more without that header and remembers the form that worked , nothing has to be set
- When the second request is redirected too the error is `The proxy refused the tunnel with the status 302 Found , it redirects to the private address http://10.10.34.35:80 which is not followed` , a permanent `NetworkError`
- A proxy that hides the address is never touched by this : `https` , `socks5s` or an `mtproxy` with an `ee` secret

?> A redirect of a proxy to another public proxy is followed by itself , up to `5` times

## Tuning

These are read from the environment , the defaults fit most cases

| Name | Default | Meaning |
|------------|------------|------------|
| `CONNECT_TIMEOUT` | `10` | Seconds for opening one connection , the proxy negotiation included |
| `CONNECT_ATTEMPTS` | `4` | Tries before `connect()` or a media connection gives up |
| `HANDSHAKE_TIMEOUT` | `15` | Seconds to wait for each answer while the auth key is created |
| `PING_INTERVAL` | `60` | Seconds of silence before a ping is sent |
| `READ_TIMEOUT` | `60` | Seconds a started packet may stay incomplete |
| `RECONNECT_MAX_DELAY` | `30` | The longest pause between two reconnects |

```php
putenv('PING_INTERVAL=30');
putenv('RECONNECT_MAX_DELAY=10');
```

## Tests

The network layer has its own tests , they run offline against a mock data center and mock proxies on both drivers

```bash
php tests/run.php --driver=both
php tests/run.php --driver=swoole recovery
php tests/run.php --help
```
