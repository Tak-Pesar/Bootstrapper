[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / draftMessage

# draftMessage

Represents a message draft

```tl
draftMessage#60fe3294 flags:# no_webpage:flags.1?true invert_media:flags.6?true reply_to:flags.4?InputReplyTo message:string entities:flags.3?Vector<MessageEntity> media:flags.5?InputMedia date:int effect:flags.7?long suggested_post:flags.8?SuggestedPost rich_message:flags.9?RichMessage = DraftMessage;
```

* ID : `#60fe3294`
* Schema : API , Layer 233
* Added : [Layer 53](../../layer/53/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/draftMessage/](https://tl.liveproto.dev/constructor/draftMessage/)
* Telegram docs : [core.telegram.org/constructor/draftMessage](https://core.telegram.org/constructor/draftMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `no_webpage` | `true` | Flag `flags.1` | Whether no webpage preview will be generated |
| `invert_media` | `true` | Flag `flags.6` | If set, any eventual webpage preview will be shown on top of the message instead of at the bottom |
| `reply_to` | [`InputReplyTo`](../../type/InputReplyTo/README.md) | Optional `flags.4` | If set, indicates that the message should be sent in reply to the specified message or story |
| `message` | `string` | Required | The draft |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.3` | Message entities for styled text |
| `media` | [`InputMedia`](../../type/InputMedia/README.md) | Optional `flags.5` | Media |
| `date` | `int` | Required | Date of last update of the draft |
| `effect` | `long` | Optional `flags.7` | A message effect that should be played as specified here |
| `suggested_post` | [`SuggestedPost`](../../type/SuggestedPost/README.md) | Optional `flags.8` | Used to suggest a post to a channel, see here for more info on the full flow |
| `rich_message` | [`RichMessage`](../../type/RichMessage/README.md) | Optional `flags.9` |  |

## Type

[`DraftMessage`](../../type/DraftMessage/README.md)

Other constructors of this type : [`draftMessageEmpty`](../../constructor/draftMessageEmpty/README.md)

## Related

[`draftMessageEmpty`](../../constructor/draftMessageEmpty/README.md) , [`updateDraftMessage`](../../constructor/updateDraftMessage/README.md) , [`sendMessageStopDraftAction`](../../constructor/sendMessageStopDraftAction/README.md) , [`sendMessageTextDraftAction`](../../constructor/sendMessageTextDraftAction/README.md) , [`sendMessageRichMessageDraftAction`](../../constructor/sendMessageRichMessageDraftAction/README.md) , [`inputSendMessageRichMessageDraftAction`](../../constructor/inputSendMessageRichMessageDraftAction/README.md) , [`message`](../../constructor/message/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md)

## Layer history

* [Layer 234](../../layer/234/README.md) : Changed
* [Layer 227](../../layer/227/README.md) : Changed
* [Layer 206](../../layer/206/README.md) : Changed
* [Layer 182](../../layer/182/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Added
