[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / richMessage

# richMessage

```tl
richMessage#baf39d8b flags:# rtl:flags.0?true part:flags.1?true blocks:Vector<PageBlock> photos:Vector<Photo> documents:Vector<Document> = RichMessage;
```

* ID : `#baf39d8b`
* Schema : API , Layer 233
* Added : [Layer 227](../../layer/227/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/richMessage/](https://tl.liveproto.dev/constructor/richMessage/)
* Telegram docs : [core.telegram.org/constructor/richMessage](https://core.telegram.org/constructor/richMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `rtl` | `true` | Flag `flags.0` |  |
| `part` | `true` | Flag `flags.1` |  |
| `blocks` | `Vector<`[`PageBlock`](../../type/PageBlock/README.md)`>` | Required |  |
| `photos` | `Vector<`[`Photo`](../../type/Photo/README.md)`>` | Required |  |
| `documents` | `Vector<`[`Document`](../../type/Document/README.md)`>` | Required |  |

## Type

[`RichMessage`](../../type/RichMessage/README.md)

## Related

[`inputRichMessage`](../../constructor/inputRichMessage/README.md) , [`inputRichMessageHTML`](../../constructor/inputRichMessageHTML/README.md) , [`inputRichMessageMarkdown`](../../constructor/inputRichMessageMarkdown/README.md) , [`botInlineMessageRichMessage`](../../constructor/botInlineMessageRichMessage/README.md) , [`inputBotInlineMessageRichMessage`](../../constructor/inputBotInlineMessageRichMessage/README.md) , [`sendMessageRichMessageDraftAction`](../../constructor/sendMessageRichMessageDraftAction/README.md) , [`inputSendMessageRichMessageDraftAction`](../../constructor/inputSendMessageRichMessageDraftAction/README.md) , [`message`](../../constructor/message/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Added
