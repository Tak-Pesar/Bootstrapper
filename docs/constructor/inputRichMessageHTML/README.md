[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputRichMessageHTML

# inputRichMessageHTML

```tl
inputRichMessageHTML#dacb836a flags:# rtl:flags.0?true noautolink:flags.1?true html:string files:flags.2?Vector<InputRichFile> = InputRichMessage;
```

* ID : `#dacb836a`
* Schema : API , Layer 233
* Added : [Layer 227](../../layer/227/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputRichMessageHTML/](https://tl.liveproto.dev/constructor/inputRichMessageHTML/)
* Telegram docs : [core.telegram.org/constructor/inputRichMessageHTML](https://core.telegram.org/constructor/inputRichMessageHTML)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `rtl` | `true` | Flag `flags.0` |  |
| `noautolink` | `true` | Flag `flags.1` |  |
| `html` | `string` | Required |  |
| `files` | `Vector<`[`InputRichFile`](../../type/InputRichFile/README.md)`>` | Optional `flags.2` |  |

## Type

[`InputRichMessage`](../../type/InputRichMessage/README.md)

Other constructors of this type : [`inputRichMessage`](../../constructor/inputRichMessage/README.md) , [`inputRichMessageMarkdown`](../../constructor/inputRichMessageMarkdown/README.md)

## Related

[`inputRichMessage`](../../constructor/inputRichMessage/README.md) , [`inputRichMessageMarkdown`](../../constructor/inputRichMessageMarkdown/README.md) , [`inputBotInlineMessageRichMessage`](../../constructor/inputBotInlineMessageRichMessage/README.md) , [`inputSendMessageRichMessageDraftAction`](../../constructor/inputSendMessageRichMessageDraftAction/README.md) , [`richMessage`](../../constructor/richMessage/README.md) , [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputMessageID`](../../constructor/inputMessageID/README.md) , [`inputMessagePinned`](../../constructor/inputMessagePinned/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Added
