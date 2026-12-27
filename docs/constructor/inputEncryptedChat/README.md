[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputEncryptedChat

# inputEncryptedChat

An e2e encrypted chat

```tl
inputEncryptedChat#f141b5e1 chat_id:int access_hash:long = InputEncryptedChat;
```

* ID : `#f141b5e1`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputEncryptedChat/](https://tl.liveproto.dev/constructor/inputEncryptedChat/)
* Telegram docs : [core.telegram.org/constructor/inputEncryptedChat](https://core.telegram.org/constructor/inputEncryptedChat)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chat_id` | `int` | Required | Chat ID |
| `access_hash` | `long` | Required | Access hash from [encryptedChat](../../constructor/encryptedChat/README.md), [encryptedChatWaiting](../../constructor/encryptedChatWaiting/README.md) or [encryptedChatRequested](../../constructor/encryptedChatRequested/README.md) |

## Type

[`InputEncryptedChat`](../../type/InputEncryptedChat/README.md)

## Related

[`encryptedChat`](../../constructor/encryptedChat/README.md) , [`encryptedChatDiscarded`](../../constructor/encryptedChatDiscarded/README.md) , [`encryptedChatEmpty`](../../constructor/encryptedChatEmpty/README.md) , [`encryptedChatRequested`](../../constructor/encryptedChatRequested/README.md) , [`encryptedChatWaiting`](../../constructor/encryptedChatWaiting/README.md) , [`inputChatPhoto`](../../constructor/inputChatPhoto/README.md) , [`inputChatTheme`](../../constructor/inputChatTheme/README.md) , [`inputEncryptedFile`](../../constructor/inputEncryptedFile/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
