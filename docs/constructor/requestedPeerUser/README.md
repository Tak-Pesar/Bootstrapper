[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / requestedPeerUser

# requestedPeerUser

Info about a user, shared by a user with the currently logged in bot using [messages.sendBotRequestedPeer](../../method/messages.sendBotRequestedPeer/README.md)

```tl
requestedPeerUser#d62ff46a flags:# user_id:long first_name:flags.0?string last_name:flags.0?string username:flags.1?string photo:flags.2?Photo = RequestedPeer;
```

* ID : `#d62ff46a`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/requestedPeerUser/](https://tl.liveproto.dev/constructor/requestedPeerUser/)
* Telegram docs : [core.telegram.org/constructor/requestedPeerUser](https://core.telegram.org/constructor/requestedPeerUser)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `user_id` | `long` | Required | User ID |
| `first_name` | `string` | Optional `flags.0` | First name |
| `last_name` | `string` | Optional `flags.0` | Last name |
| `username` | `string` | Optional `flags.1` | Username |
| `photo` | [`Photo`](../../type/Photo/README.md) | Optional `flags.2` | Profile photo |

## Type

[`RequestedPeer`](../../type/RequestedPeer/README.md)

Other constructors of this type : [`requestedPeerChat`](../../constructor/requestedPeerChat/README.md) , [`requestedPeerChannel`](../../constructor/requestedPeerChannel/README.md)

## Related

[`peerUser`](../../constructor/peerUser/README.md) , [`inputPeerUser`](../../constructor/inputPeerUser/README.md) , [`requestedPeerChannel`](../../constructor/requestedPeerChannel/README.md) , [`requestedPeerChat`](../../constructor/requestedPeerChat/README.md) , [`messageActionRequestedPeer`](../../constructor/messageActionRequestedPeer/README.md) , [`requestPeerTypeUser`](../../constructor/requestPeerTypeUser/README.md) , [`walletTransactionPeerUser`](../../constructor/walletTransactionPeerUser/README.md) , [`botCommandScopePeerUser`](../../constructor/botCommandScopePeerUser/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
