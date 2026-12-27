[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / quickReply

# quickReply

A quick reply shortcut

```tl
quickReply#697102b shortcut_id:int shortcut:string top_message:int count:int = QuickReply;
```

* ID : `#0697102b`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/quickReply/](https://tl.liveproto.dev/constructor/quickReply/)
* Telegram docs : [core.telegram.org/constructor/quickReply](https://core.telegram.org/constructor/quickReply)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `shortcut_id` | `int` | Required | Unique shortcut ID |
| `shortcut` | `string` | Required | Shortcut name |
| `top_message` | `int` | Required | ID of the last message in the shortcut |
| `count` | `int` | Required | Total number of messages in the shortcut |

## Type

[`QuickReply`](../../type/QuickReply/README.md)

## Related

[`inputQuickReplyShortcut`](../../constructor/inputQuickReplyShortcut/README.md) , [`updateDeleteQuickReply`](../../constructor/updateDeleteQuickReply/README.md) , [`updateNewQuickReply`](../../constructor/updateNewQuickReply/README.md) , [`updateQuickReplyMessage`](../../constructor/updateQuickReplyMessage/README.md) , [`inputQuickReplyShortcutId`](../../constructor/inputQuickReplyShortcutId/README.md) , [`updateDeleteQuickReplyMessages`](../../constructor/updateDeleteQuickReplyMessages/README.md) , [`messageReplyHeader`](../../constructor/messageReplyHeader/README.md) , [`replyInlineMarkup`](../../constructor/replyInlineMarkup/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
