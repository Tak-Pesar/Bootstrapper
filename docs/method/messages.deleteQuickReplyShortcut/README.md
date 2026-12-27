[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / deleteQuickReplyShortcut

# messages.deleteQuickReplyShortcut

```tl
messages.deleteQuickReplyShortcut#3cc04740 shortcut_id:int = Bool;
```

* ID : `#3cc04740`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.deleteQuickReplyShortcut/](https://tl.liveproto.dev/method/messages.deleteQuickReplyShortcut/)
* Telegram docs : [core.telegram.org/method/messages.deleteQuickReplyShortcut](https://core.telegram.org/method/messages.deleteQuickReplyShortcut)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `shortcut_id` | `int` | Required | Shortcut ID |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `SHORTCUT_INVALID` | The specified shortcut is invalid |

## Related

[`messages.checkQuickReplyShortcut`](../../method/messages.checkQuickReplyShortcut/README.md) , [`messages.editQuickReplyShortcut`](../../method/messages.editQuickReplyShortcut/README.md) , [`messages.deleteQuickReplyMessages`](../../method/messages.deleteQuickReplyMessages/README.md) , [`messages.getQuickReplyMessages`](../../method/messages.getQuickReplyMessages/README.md) , [`messages.sendQuickReplyMessages`](../../method/messages.sendQuickReplyMessages/README.md) , [`messages.getQuickReplies`](../../method/messages.getQuickReplies/README.md) , [`messages.reorderQuickReplies`](../../method/messages.reorderQuickReplies/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
