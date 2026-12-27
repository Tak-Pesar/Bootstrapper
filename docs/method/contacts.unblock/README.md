[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / unblock

# contacts.unblock

Deletes a peer from a blocklist, see here for more info

```tl
contacts.unblock#b550d328 flags:# my_stories_from:flags.0?true id:InputPeer = Bool;
```

* ID : `#b550d328`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.unblock/](https://tl.liveproto.dev/method/contacts.unblock/)
* Telegram docs : [core.telegram.org/method/contacts.unblock](https://core.telegram.org/method/contacts.unblock)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `my_stories_from` | `true` | Flag `flags.0` | Whether the peer should be removed from the story blocklist; if not set, the peer will be removed from the main blocklist, see here for more info |
| `id` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CONTACT_ID_INVALID` | The provided contact ID is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Layer history

* [Layer 161](../../layer/161/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
