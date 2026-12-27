[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / checkQuickReplyShortcut

# messages.checkQuickReplyShortcut

Before offering the user the choice to add a message to a quick reply shortcut, to make sure that none of the limits specified here were reached

```tl
messages.checkQuickReplyShortcut#f1d0fbd3 shortcut:string = Bool;
```

* ID : `#f1d0fbd3`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.checkQuickReplyShortcut/](https://tl.liveproto.dev/method/messages.checkQuickReplyShortcut/)
* Telegram docs : [core.telegram.org/method/messages.checkQuickReplyShortcut](https://core.telegram.org/method/messages.checkQuickReplyShortcut)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `shortcut` | `string` | Required | Shorcut name (not ID!) |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |

## Related

[`messages.deleteQuickReplyShortcut`](../../method/messages.deleteQuickReplyShortcut/README.md) , [`messages.editQuickReplyShortcut`](../../method/messages.editQuickReplyShortcut/README.md) , [`messages.deleteQuickReplyMessages`](../../method/messages.deleteQuickReplyMessages/README.md) , [`messages.getQuickReplyMessages`](../../method/messages.getQuickReplyMessages/README.md) , [`messages.sendQuickReplyMessages`](../../method/messages.sendQuickReplyMessages/README.md) , [`messages.getQuickReplies`](../../method/messages.getQuickReplies/README.md) , [`messages.reorderQuickReplies`](../../method/messages.reorderQuickReplies/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
