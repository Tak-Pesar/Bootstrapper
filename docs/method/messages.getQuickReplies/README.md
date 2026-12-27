[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getQuickReplies

# messages.getQuickReplies

Fetch basic info about all existing quick reply shortcuts

```tl
messages.getQuickReplies#d483f2a8 hash:long = messages.QuickReplies;
```

* ID : `#d483f2a8`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getQuickReplies/](https://tl.liveproto.dev/method/messages.getQuickReplies/)
* Telegram docs : [core.telegram.org/method/messages.getQuickReplies](https://core.telegram.org/method/messages.getQuickReplies)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash for pagination, generated as specified here (not the usual algorithm used for hash generation.) |

## Result

[`messages.QuickReplies`](../../type/messages.QuickReplies/README.md)

Constructors that can be returned : [`messages.quickReplies`](../../constructor/messages.quickReplies/README.md) , [`messages.quickRepliesNotModified`](../../constructor/messages.quickRepliesNotModified/README.md)

## Related

[`messages.reorderQuickReplies`](../../method/messages.reorderQuickReplies/README.md) , [`messages.getReplies`](../../method/messages.getReplies/README.md) , [`messages.getQuickReplyMessages`](../../method/messages.getQuickReplyMessages/README.md) , [`messages.checkQuickReplyShortcut`](../../method/messages.checkQuickReplyShortcut/README.md) , [`messages.deleteQuickReplyMessages`](../../method/messages.deleteQuickReplyMessages/README.md) , [`messages.deleteQuickReplyShortcut`](../../method/messages.deleteQuickReplyShortcut/README.md) , [`messages.editQuickReplyShortcut`](../../method/messages.editQuickReplyShortcut/README.md) , [`messages.sendQuickReplyMessages`](../../method/messages.sendQuickReplyMessages/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
