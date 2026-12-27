[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageReportOption

# messageReportOption

Report menu option

```tl
messageReportOption#7903e3d9 text:string option:bytes = MessageReportOption;
```

* ID : `#7903e3d9`
* Schema : API , Layer 233
* Added : [Layer 189](../../layer/189/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageReportOption/](https://tl.liveproto.dev/constructor/messageReportOption/)
* Telegram docs : [core.telegram.org/constructor/messageReportOption](https://core.telegram.org/constructor/messageReportOption)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `text` | `string` | Required | Option title |
| `option` | `bytes` | Required | Option identifier: if the user selects this option, re-invoke [messages.report](../../method/messages.report/README.md), passing this option to option |

## Type

[`MessageReportOption`](../../type/MessageReportOption/README.md)

## Related

[`sponsoredMessageReportOption`](../../constructor/sponsoredMessageReportOption/README.md) , [`messagePeerVoteInputOption`](../../constructor/messagePeerVoteInputOption/README.md) , [`reportResultChooseOption`](../../constructor/reportResultChooseOption/README.md) , [`message`](../../constructor/message/README.md) , [`dcOption`](../../constructor/dcOption/README.md) , [`draftMessage`](../../constructor/draftMessage/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md) , [`ephemeralMessage`](../../constructor/ephemeralMessage/README.md)

## Layer history

* [Layer 189](../../layer/189/README.md) : Added
