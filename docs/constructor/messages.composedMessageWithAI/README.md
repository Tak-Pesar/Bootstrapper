[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / composedMessageWithAI

# messages.composedMessageWithAI

Represents a message modified by AI

```tl
messages.composedMessageWithAI#90d7adfa flags:# result_text:TextWithEntities diff_text:flags.0?TextWithEntities = messages.ComposedMessageWithAI;
```

* ID : `#90d7adfa`
* Schema : API , Layer 233
* Added : [Layer 224](../../layer/224/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.composedMessageWithAI/](https://tl.liveproto.dev/constructor/messages.composedMessageWithAI/)
* Telegram docs : [core.telegram.org/constructor/messages.composedMessageWithAI](https://core.telegram.org/constructor/messages.composedMessageWithAI)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `result_text` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | The modified message |
| `diff_text` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Optional `flags.0` | If only the proofreading mode ([messages.composeMessageWithAI](../../method/messages.composeMessageWithAI/README.md).proofread) is enabled, this field will be populated with a "pre-rendered" diff between the old and the new message text using only diff entities |

## Type

[`messages.ComposedMessageWithAI`](../../type/messages.ComposedMessageWithAI/README.md)

## Related

[`messages.composedRichMessageWithAI`](../../constructor/messages.composedRichMessageWithAI/README.md) , [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.discussionMessage`](../../constructor/messages.discussionMessage/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.messageViews`](../../constructor/messages.messageViews/README.md) , [`messages.sponsoredMessages`](../../constructor/messages.sponsoredMessages/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Added
