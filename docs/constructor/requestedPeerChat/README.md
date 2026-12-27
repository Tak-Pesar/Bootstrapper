[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / requestedPeerChat

# requestedPeerChat

Info about a chat, shared by a user with the currently logged in bot using [messages.sendBotRequestedPeer](../../method/messages.sendBotRequestedPeer/README.md)

```tl
requestedPeerChat#7307544f flags:# chat_id:long title:flags.0?string photo:flags.2?Photo = RequestedPeer;
```

* ID : `#7307544f`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/requestedPeerChat/](https://tl.liveproto.dev/constructor/requestedPeerChat/)
* Telegram docs : [core.telegram.org/constructor/requestedPeerChat](https://core.telegram.org/constructor/requestedPeerChat)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `chat_id` | `long` | Required | Chat ID |
| `title` | `string` | Optional `flags.0` | Chat title |
| `photo` | [`Photo`](../../type/Photo/README.md) | Optional `flags.2` | Chat photo |

## Type

[`RequestedPeer`](../../type/RequestedPeer/README.md)

Other constructors of this type : [`requestedPeerUser`](../../constructor/requestedPeerUser/README.md) , [`requestedPeerChannel`](../../constructor/requestedPeerChannel/README.md)

## Related

[`peerChat`](../../constructor/peerChat/README.md) , [`encryptedChatRequested`](../../constructor/encryptedChatRequested/README.md) , [`inputPeerChat`](../../constructor/inputPeerChat/README.md) , [`requestedPeerChannel`](../../constructor/requestedPeerChannel/README.md) , [`requestedPeerUser`](../../constructor/requestedPeerUser/README.md) , [`messageActionRequestedPeer`](../../constructor/messageActionRequestedPeer/README.md) , [`requestPeerTypeChat`](../../constructor/requestPeerTypeChat/README.md) , [`attachMenuPeerTypeChat`](../../constructor/attachMenuPeerTypeChat/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
