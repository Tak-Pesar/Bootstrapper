[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageEmpty

# messageEmpty

Empty constructor, non-existent message

```tl
messageEmpty#90a6ca84 flags:# id:int peer_id:flags.0?Peer = Message;
```

* ID : `#90a6ca84`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageEmpty/](https://tl.liveproto.dev/constructor/messageEmpty/)
* Telegram docs : [core.telegram.org/constructor/messageEmpty](https://core.telegram.org/constructor/messageEmpty)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `id` | `int` | Required | Message identifier |
| `peer_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.0` | Peer ID, the chat where this message was sent |

## Type

[`Message`](../../type/Message/README.md)

Other constructors of this type : [`message`](../../constructor/message/README.md) , [`messageService`](../../constructor/messageService/README.md)

## Related

[`draftMessageEmpty`](../../constructor/draftMessageEmpty/README.md) , [`messageActionEmpty`](../../constructor/messageActionEmpty/README.md) , [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`channelMessagesFilterEmpty`](../../constructor/channelMessagesFilterEmpty/README.md) , [`inputMessagesFilterEmpty`](../../constructor/inputMessagesFilterEmpty/README.md) , [`message`](../../constructor/message/README.md) , [`chatEmpty`](../../constructor/chatEmpty/README.md) , [`documentEmpty`](../../constructor/documentEmpty/README.md)

## Layer history

* [Layer 123](../../layer/123/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
