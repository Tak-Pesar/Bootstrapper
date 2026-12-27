[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / getTopPeers

# contacts.getTopPeers

Get most used peers

```tl
contacts.getTopPeers#973478b6 flags:# correspondents:flags.0?true bots_pm:flags.1?true bots_inline:flags.2?true phone_calls:flags.3?true forward_users:flags.4?true forward_chats:flags.5?true groups:flags.10?true channels:flags.15?true bots_app:flags.16?true bots_guestchat:flags.17?true offset:int limit:int hash:long = contacts.TopPeers;
```

* ID : `#973478b6`
* Schema : API , Layer 233
* Added : [Layer 52](../../layer/52/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.getTopPeers/](https://tl.liveproto.dev/method/contacts.getTopPeers/)
* Telegram docs : [core.telegram.org/method/contacts.getTopPeers](https://core.telegram.org/method/contacts.getTopPeers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `correspondents` | `true` | Flag `flags.0` | Users we've chatted most frequently with |
| `bots_pm` | `true` | Flag `flags.1` | Most used bots |
| `bots_inline` | `true` | Flag `flags.2` | Most used inline bots |
| `phone_calls` | `true` | Flag `flags.3` | Most frequently called users |
| `forward_users` | `true` | Flag `flags.4` | Users to which the users often forwards messages to |
| `forward_chats` | `true` | Flag `flags.5` | Chats to which the users often forwards messages to |
| `groups` | `true` | Flag `flags.10` | Often-opened groups and supergroups |
| `channels` | `true` | Flag `flags.15` | Most frequently visited channels |
| `bots_app` | `true` | Flag `flags.16` | Most frequently used Main Mini Bot Apps |
| `bots_guestchat` | `true` | Flag `flags.17` | Most frequently used guest bots |
| `offset` | `int` | Required | Offset for pagination |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`contacts.TopPeers`](../../type/contacts.TopPeers/README.md)

Constructors that can be returned : [`contacts.topPeersNotModified`](../../constructor/contacts.topPeersNotModified/README.md) , [`contacts.topPeers`](../../constructor/contacts.topPeers/README.md) , [`contacts.topPeersDisabled`](../../constructor/contacts.topPeersDisabled/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `TYPES_EMPTY` | No top peer type was provided |

## Related

[`contacts.toggleTopPeers`](../../method/contacts.toggleTopPeers/README.md) , [`contacts.resetTopPeerRating`](../../method/contacts.resetTopPeerRating/README.md) , [`contacts.getSponsoredPeers`](../../method/contacts.getSponsoredPeers/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Changed
* [Layer 185](../../layer/185/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Changed
* [Layer 68](../../layer/68/README.md) : Changed
* [Layer 52](../../layer/52/README.md) : Added
