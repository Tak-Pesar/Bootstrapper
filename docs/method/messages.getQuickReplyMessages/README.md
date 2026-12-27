[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getQuickReplyMessages

# messages.getQuickReplyMessages

Fetch (a subset or all) messages in a quick reply shortcut

```tl
messages.getQuickReplyMessages#94a495c3 flags:# shortcut_id:int id:flags.0?Vector<int> hash:long = messages.Messages;
```

* ID : `#94a495c3`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getQuickReplyMessages/](https://tl.liveproto.dev/method/messages.getQuickReplyMessages/)
* Telegram docs : [core.telegram.org/method/messages.getQuickReplyMessages](https://core.telegram.org/method/messages.getQuickReplyMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `shortcut_id` | `int` | Required | Quick reply shortcut ID |
| `id` | `Vector<int>` | Optional `flags.0` | IDs of the messages to fetch, if empty fetches all of them |
| `hash` | `long` | Required | Hash for pagination, generated as specified here (not the usual algorithm used for hash generation) |

## Result

[`messages.Messages`](../../type/messages.Messages/README.md)

Constructors that can be returned : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `SHORTCUT_INVALID` | The specified shortcut is invalid |

## Related

[`messages.deleteQuickReplyMessages`](../../method/messages.deleteQuickReplyMessages/README.md) , [`messages.sendQuickReplyMessages`](../../method/messages.sendQuickReplyMessages/README.md) , [`messages.checkQuickReplyShortcut`](../../method/messages.checkQuickReplyShortcut/README.md) , [`messages.deleteQuickReplyShortcut`](../../method/messages.deleteQuickReplyShortcut/README.md) , [`messages.editQuickReplyShortcut`](../../method/messages.editQuickReplyShortcut/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.getDiscussionMessage`](../../method/messages.getDiscussionMessage/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
