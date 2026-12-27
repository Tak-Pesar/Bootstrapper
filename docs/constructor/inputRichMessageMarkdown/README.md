[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputRichMessageMarkdown

# inputRichMessageMarkdown

```tl
inputRichMessageMarkdown#4b572c flags:# rtl:flags.0?true noautolink:flags.1?true markdown:string files:flags.2?Vector<InputRichFile> = InputRichMessage;
```

* ID : `#004b572c`
* Schema : API , Layer 233
* Added : [Layer 227](../../layer/227/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputRichMessageMarkdown/](https://tl.liveproto.dev/constructor/inputRichMessageMarkdown/)
* Telegram docs : [core.telegram.org/constructor/inputRichMessageMarkdown](https://core.telegram.org/constructor/inputRichMessageMarkdown)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `rtl` | `true` | Flag `flags.0` |  |
| `noautolink` | `true` | Flag `flags.1` |  |
| `markdown` | `string` | Required |  |
| `files` | `Vector<`[`InputRichFile`](../../type/InputRichFile/README.md)`>` | Optional `flags.2` |  |

## Type

[`InputRichMessage`](../../type/InputRichMessage/README.md)

Other constructors of this type : [`inputRichMessage`](../../constructor/inputRichMessage/README.md) , [`inputRichMessageHTML`](../../constructor/inputRichMessageHTML/README.md)

## Related

[`inputRichMessage`](../../constructor/inputRichMessage/README.md) , [`inputRichMessageHTML`](../../constructor/inputRichMessageHTML/README.md) , [`inputBotInlineMessageRichMessage`](../../constructor/inputBotInlineMessageRichMessage/README.md) , [`inputSendMessageRichMessageDraftAction`](../../constructor/inputSendMessageRichMessageDraftAction/README.md) , [`richMessage`](../../constructor/richMessage/README.md) , [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputMessageID`](../../constructor/inputMessageID/README.md) , [`inputMessagePinned`](../../constructor/inputMessagePinned/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Added
