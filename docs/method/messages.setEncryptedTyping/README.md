[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / setEncryptedTyping

# messages.setEncryptedTyping

Send typing event by the current user to a secret chat

```tl
messages.setEncryptedTyping#791451ed peer:InputEncryptedChat typing:Bool = Bool;
```

* ID : `#791451ed`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.setEncryptedTyping/](https://tl.liveproto.dev/method/messages.setEncryptedTyping/)
* Telegram docs : [core.telegram.org/method/messages.setEncryptedTyping](https://core.telegram.org/method/messages.setEncryptedTyping)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputEncryptedChat`](../../type/InputEncryptedChat/README.md) | Required | Secret chat ID |
| `typing` | [`Bool`](../../type/Bool/README.md) | Required | Typing.Possible values:([boolTrue](../../constructor/boolTrue/README.md)), if the user started typing and more than 5 seconds have passed since the last request([boolFalse](../../constructor/boolFalse/README.md)), if the user stopped typing |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |

## Related

[`messages.setTyping`](../../method/messages.setTyping/README.md) , [`messages.sendEncrypted`](../../method/messages.sendEncrypted/README.md) , [`messages.readEncryptedHistory`](../../method/messages.readEncryptedHistory/README.md) , [`messages.reportEncryptedSpam`](../../method/messages.reportEncryptedSpam/README.md) , [`messages.sendEncryptedFile`](../../method/messages.sendEncryptedFile/README.md) , [`messages.sendEncryptedService`](../../method/messages.sendEncryptedService/README.md) , [`messages.uploadEncryptedFile`](../../method/messages.uploadEncryptedFile/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
