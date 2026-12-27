[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / reportEncryptedSpam

# messages.reportEncryptedSpam

Report a secret chat for spam

```tl
messages.reportEncryptedSpam#4b0c8c0f peer:InputEncryptedChat = Bool;
```

* ID : `#4b0c8c0f`
* Schema : API , Layer 233
* Added : [Layer 62](../../layer/62/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.reportEncryptedSpam/](https://tl.liveproto.dev/method/messages.reportEncryptedSpam/)
* Telegram docs : [core.telegram.org/method/messages.reportEncryptedSpam](https://core.telegram.org/method/messages.reportEncryptedSpam)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputEncryptedChat`](../../type/InputEncryptedChat/README.md) | Required | The secret chat to report |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |

## Related

[`messages.reportSpam`](../../method/messages.reportSpam/README.md) , [`messages.sendEncrypted`](../../method/messages.sendEncrypted/README.md) , [`messages.readEncryptedHistory`](../../method/messages.readEncryptedHistory/README.md) , [`messages.sendEncryptedFile`](../../method/messages.sendEncryptedFile/README.md) , [`messages.sendEncryptedService`](../../method/messages.sendEncryptedService/README.md) , [`messages.setEncryptedTyping`](../../method/messages.setEncryptedTyping/README.md) , [`messages.uploadEncryptedFile`](../../method/messages.uploadEncryptedFile/README.md)

## Layer history

* [Layer 62](../../layer/62/README.md) : Added
* [Layer 8](../../layer/8/README.md) : Added
