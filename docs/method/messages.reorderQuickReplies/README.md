[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / reorderQuickReplies

# messages.reorderQuickReplies

Reorder quick reply shortcuts

```tl
messages.reorderQuickReplies#60331907 order:Vector<int> = Bool;
```

* ID : `#60331907`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.reorderQuickReplies/](https://tl.liveproto.dev/method/messages.reorderQuickReplies/)
* Telegram docs : [core.telegram.org/method/messages.reorderQuickReplies](https://core.telegram.org/method/messages.reorderQuickReplies)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `order` | `Vector<int>` | Required | IDs of all created quick reply shortcuts, in the desired order |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |

## Related

[`messages.getQuickReplies`](../../method/messages.getQuickReplies/README.md) , [`messages.getReplies`](../../method/messages.getReplies/README.md) , [`messages.checkQuickReplyShortcut`](../../method/messages.checkQuickReplyShortcut/README.md) , [`messages.deleteQuickReplyMessages`](../../method/messages.deleteQuickReplyMessages/README.md) , [`messages.deleteQuickReplyShortcut`](../../method/messages.deleteQuickReplyShortcut/README.md) , [`messages.editQuickReplyShortcut`](../../method/messages.editQuickReplyShortcut/README.md) , [`messages.getQuickReplyMessages`](../../method/messages.getQuickReplyMessages/README.md) , [`messages.sendQuickReplyMessages`](../../method/messages.sendQuickReplyMessages/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
