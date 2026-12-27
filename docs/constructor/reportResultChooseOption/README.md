[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / reportResultChooseOption

# reportResultChooseOption

The user must choose one of the following options, and then [messages.report](../../method/messages.report/README.md) must be re-invoked, passing the option's option identifier to [messages.report](../../method/messages.report/README.md).option

```tl
reportResultChooseOption#f0e4e0b6 title:string options:Vector<MessageReportOption> = ReportResult;
```

* ID : `#f0e4e0b6`
* Schema : API , Layer 233
* Added : [Layer 189](../../layer/189/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/reportResultChooseOption/](https://tl.liveproto.dev/constructor/reportResultChooseOption/)
* Telegram docs : [core.telegram.org/constructor/reportResultChooseOption](https://core.telegram.org/constructor/reportResultChooseOption)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `title` | `string` | Required | Title of the option popup |
| `options` | `Vector<`[`MessageReportOption`](../../type/MessageReportOption/README.md)`>` | Required | Available options, rendered as menu entries |

## Type

[`ReportResult`](../../type/ReportResult/README.md)

Other constructors of this type : [`reportResultAddComment`](../../constructor/reportResultAddComment/README.md) , [`reportResultReported`](../../constructor/reportResultReported/README.md)

## Related

[`messageReportOption`](../../constructor/messageReportOption/README.md) , [`reportResultReported`](../../constructor/reportResultReported/README.md) , [`reportResultAddComment`](../../constructor/reportResultAddComment/README.md) , [`sponsoredMessageReportOption`](../../constructor/sponsoredMessageReportOption/README.md) , [`dcOption`](../../constructor/dcOption/README.md) , [`pollResults`](../../constructor/pollResults/README.md) , [`shippingOption`](../../constructor/shippingOption/README.md) , [`botInlineResult`](../../constructor/botInlineResult/README.md)

## Layer history

* [Layer 189](../../layer/189/README.md) : Added
