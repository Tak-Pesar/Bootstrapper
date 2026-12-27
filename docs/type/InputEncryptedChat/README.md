[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputEncryptedChat

# InputEncryptedChat

An e2e encrypted chat

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputEncryptedChat/](https://tl.liveproto.dev/type/InputEncryptedChat/)
* Telegram docs : [core.telegram.org/type/InputEncryptedChat](https://core.telegram.org/type/InputEncryptedChat)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputEncryptedChat`](../../constructor/inputEncryptedChat/README.md) | `#f141b5e1` | An e2e encrypted chat |

## Signature

```tl
inputEncryptedChat#f141b5e1 chat_id:int access_hash:long = InputEncryptedChat;
```

## Used by

### Accepted by 8

[`messages.acceptEncryption`](../../method/messages.acceptEncryption/README.md) , [`messages.readEncryptedHistory`](../../method/messages.readEncryptedHistory/README.md) , [`messages.reportEncryptedSpam`](../../method/messages.reportEncryptedSpam/README.md) , [`messages.sendEncrypted`](../../method/messages.sendEncrypted/README.md) , [`messages.sendEncryptedFile`](../../method/messages.sendEncryptedFile/README.md) , [`messages.sendEncryptedService`](../../method/messages.sendEncryptedService/README.md) , [`messages.setEncryptedTyping`](../../method/messages.setEncryptedTyping/README.md) , [`messages.uploadEncryptedFile`](../../method/messages.uploadEncryptedFile/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
