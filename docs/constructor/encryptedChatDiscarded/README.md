[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / encryptedChatDiscarded

# encryptedChatDiscarded

Discarded or deleted chat

```tl
encryptedChatDiscarded#1e1c7c45 flags:# history_deleted:flags.0?true id:int = EncryptedChat;
```

* ID : `#1e1c7c45`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/encryptedChatDiscarded/](https://tl.liveproto.dev/constructor/encryptedChatDiscarded/)
* Telegram docs : [core.telegram.org/constructor/encryptedChatDiscarded](https://core.telegram.org/constructor/encryptedChatDiscarded)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `history_deleted` | `true` | Flag `flags.0` | Whether both users of this secret chat should also remove all of its messages |
| `id` | `int` | Required | Chat ID |

## Type

[`EncryptedChat`](../../type/EncryptedChat/README.md)

Other constructors of this type : [`encryptedChatEmpty`](../../constructor/encryptedChatEmpty/README.md) , [`encryptedChatWaiting`](../../constructor/encryptedChatWaiting/README.md) , [`encryptedChatRequested`](../../constructor/encryptedChatRequested/README.md) , [`encryptedChat`](../../constructor/encryptedChat/README.md)

## Related

[`encryptedChat`](../../constructor/encryptedChat/README.md) , [`encryptedChatEmpty`](../../constructor/encryptedChatEmpty/README.md) , [`encryptedChatRequested`](../../constructor/encryptedChatRequested/README.md) , [`encryptedChatWaiting`](../../constructor/encryptedChatWaiting/README.md) , [`inputEncryptedChat`](../../constructor/inputEncryptedChat/README.md) , [`updateEncryptedChatTyping`](../../constructor/updateEncryptedChatTyping/README.md) , [`chat`](../../constructor/chat/README.md) , [`chatEmpty`](../../constructor/chatEmpty/README.md)

## Layer history

* [Layer 123](../../layer/123/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
