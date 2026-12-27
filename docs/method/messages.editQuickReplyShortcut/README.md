[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / editQuickReplyShortcut

# messages.editQuickReplyShortcut

```tl
messages.editQuickReplyShortcut#5c003cef shortcut_id:int shortcut:string = Bool;
```

* ID : `#5c003cef`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.editQuickReplyShortcut/](https://tl.liveproto.dev/method/messages.editQuickReplyShortcut/)
* Telegram docs : [core.telegram.org/method/messages.editQuickReplyShortcut](https://core.telegram.org/method/messages.editQuickReplyShortcut)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `shortcut_id` | `int` | Required | Shortcut ID |
| `shortcut` | `string` | Required | New shortcut name |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |
| 400 | `SHORTCUT_INVALID` | The specified shortcut is invalid |

## Related

[`messages.checkQuickReplyShortcut`](../../method/messages.checkQuickReplyShortcut/README.md) , [`messages.deleteQuickReplyShortcut`](../../method/messages.deleteQuickReplyShortcut/README.md) , [`messages.deleteQuickReplyMessages`](../../method/messages.deleteQuickReplyMessages/README.md) , [`messages.getQuickReplyMessages`](../../method/messages.getQuickReplyMessages/README.md) , [`messages.sendQuickReplyMessages`](../../method/messages.sendQuickReplyMessages/README.md) , [`messages.getQuickReplies`](../../method/messages.getQuickReplies/README.md) , [`messages.reorderQuickReplies`](../../method/messages.reorderQuickReplies/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
