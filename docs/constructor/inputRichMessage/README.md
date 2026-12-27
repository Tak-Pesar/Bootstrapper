[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputRichMessage

# inputRichMessage

```tl
inputRichMessage#e4c449fc flags:# rtl:flags.0?true noautolink:flags.1?true blocks:Vector<PageBlock> photos:flags.2?Vector<InputPhoto> documents:flags.3?Vector<InputDocument> users:flags.4?Vector<InputUser> = InputRichMessage;
```

* ID : `#e4c449fc`
* Schema : API , Layer 233
* Added : [Layer 227](../../layer/227/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputRichMessage/](https://tl.liveproto.dev/constructor/inputRichMessage/)
* Telegram docs : [core.telegram.org/constructor/inputRichMessage](https://core.telegram.org/constructor/inputRichMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `rtl` | `true` | Flag `flags.0` |  |
| `noautolink` | `true` | Flag `flags.1` |  |
| `blocks` | `Vector<`[`PageBlock`](../../type/PageBlock/README.md)`>` | Required |  |
| `photos` | `Vector<`[`InputPhoto`](../../type/InputPhoto/README.md)`>` | Optional `flags.2` |  |
| `documents` | `Vector<`[`InputDocument`](../../type/InputDocument/README.md)`>` | Optional `flags.3` |  |
| `users` | `Vector<`[`InputUser`](../../type/InputUser/README.md)`>` | Optional `flags.4` |  |

## Type

[`InputRichMessage`](../../type/InputRichMessage/README.md)

Other constructors of this type : [`inputRichMessageHTML`](../../constructor/inputRichMessageHTML/README.md) , [`inputRichMessageMarkdown`](../../constructor/inputRichMessageMarkdown/README.md)

## Related

[`inputRichMessageHTML`](../../constructor/inputRichMessageHTML/README.md) , [`inputRichMessageMarkdown`](../../constructor/inputRichMessageMarkdown/README.md) , [`inputBotInlineMessageRichMessage`](../../constructor/inputBotInlineMessageRichMessage/README.md) , [`inputSendMessageRichMessageDraftAction`](../../constructor/inputSendMessageRichMessageDraftAction/README.md) , [`richMessage`](../../constructor/richMessage/README.md) , [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputMessageID`](../../constructor/inputMessageID/README.md) , [`inputMessagePinned`](../../constructor/inputMessagePinned/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Added
