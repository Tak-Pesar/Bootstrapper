[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / getBlocked

# contacts.getBlocked

Returns the list of blocked users

```tl
contacts.getBlocked#9a868f80 flags:# my_stories_from:flags.0?true offset:int limit:int = contacts.Blocked;
```

* ID : `#9a868f80`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.getBlocked/](https://tl.liveproto.dev/method/contacts.getBlocked/)
* Telegram docs : [core.telegram.org/method/contacts.getBlocked](https://core.telegram.org/method/contacts.getBlocked)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `my_stories_from` | `true` | Flag `flags.0` | Whether to fetch the story blocklist; if not set, will fetch the main blocklist. See here for differences between the two |
| `offset` | `int` | Required | The number of list elements to be skipped |
| `limit` | `int` | Required | The number of list elements to be returned |

## Result

[`contacts.Blocked`](../../type/contacts.Blocked/README.md)

Constructors that can be returned : [`contacts.blocked`](../../constructor/contacts.blocked/README.md) , [`contacts.blockedSlice`](../../constructor/contacts.blockedSlice/README.md)

## Related

[`contacts.setBlocked`](../../method/contacts.setBlocked/README.md)

## Layer history

* [Layer 161](../../layer/161/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
