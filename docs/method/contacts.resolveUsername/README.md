[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / resolveUsername

# contacts.resolveUsername

Resolve a @username to get peer info

```tl
contacts.resolveUsername#725afbbc flags:# username:string referer:flags.0?string = contacts.ResolvedPeer;
```

* ID : `#725afbbc`
* Schema : API , Layer 233
* Added : [Layer 20](../../layer/20/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.resolveUsername/](https://tl.liveproto.dev/method/contacts.resolveUsername/)
* Telegram docs : [core.telegram.org/method/contacts.resolveUsername](https://core.telegram.org/method/contacts.resolveUsername)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `username` | `string` | Required | @username to resolve |
| `referer` | `string` | Optional `flags.0` | Referrer ID from referral links |

## Result

[`contacts.ResolvedPeer`](../../type/contacts.ResolvedPeer/README.md)

Constructors that can be returned : [`contacts.resolvedPeer`](../../constructor/contacts.resolvedPeer/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CONNECTION_LAYER_INVALID` | Layer invalid |
| 400 | `STARREF_EXPIRED` | The specified referral link is invalid |
| 400 | `USERNAME_INVALID` | The provided username is not valid |
| 400 | `USERNAME_NOT_OCCUPIED` | The provided username is not occupied |

## Layer history

* [Layer 195](../../layer/195/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Changed
* [Layer 20](../../layer/20/README.md) : Added
