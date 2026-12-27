[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / block

# contacts.block

Adds a peer to a blocklist, see here for more info

```tl
contacts.block#2e2e8734 flags:# my_stories_from:flags.0?true id:InputPeer = Bool;
```

* ID : `#2e2e8734`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.block/](https://tl.liveproto.dev/method/contacts.block/)
* Telegram docs : [core.telegram.org/method/contacts.block](https://core.telegram.org/method/contacts.block)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `my_stories_from` | `true` | Flag `flags.0` | Whether the peer should be added to the story blocklist; if not set, the peer will be added to the main blocklist, see here for more info |
| `id` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CONTACT_ID_INVALID` | The provided contact ID is invalid |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`contacts.blockFromReplies`](../../method/contacts.blockFromReplies/README.md)

## Layer history

* [Layer 161](../../layer/161/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
