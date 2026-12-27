[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / discardEncryption

# messages.discardEncryption

Cancels a request for creation and/or delete info on secret chat

```tl
messages.discardEncryption#f393aea0 flags:# delete_history:flags.0?true chat_id:int = Bool;
```

* ID : `#f393aea0`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.discardEncryption/](https://tl.liveproto.dev/method/messages.discardEncryption/)
* Telegram docs : [core.telegram.org/method/messages.discardEncryption](https://core.telegram.org/method/messages.discardEncryption)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `delete_history` | `true` | Flag `flags.0` | Whether to delete the entire chat history for the other user as well |
| `chat_id` | `int` | Required | Secret chat ID |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ID_EMPTY` | The provided chat ID is empty |
| 400 | `ENCRYPTION_ALREADY_ACCEPTED` | Secret chat already accepted |
| 400 | `ENCRYPTION_ALREADY_DECLINED` | The secret chat was already declined |
| 400 | `ENCRYPTION_ID_INVALID` | The provided secret chat ID is invalid |

## Related

[`messages.acceptEncryption`](../../method/messages.acceptEncryption/README.md) , [`messages.requestEncryption`](../../method/messages.requestEncryption/README.md)

## Layer history

* [Layer 123](../../layer/123/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
