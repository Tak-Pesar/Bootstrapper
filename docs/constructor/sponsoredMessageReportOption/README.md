[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / sponsoredMessageReportOption

# sponsoredMessageReportOption

A report option for a sponsored message

```tl
sponsoredMessageReportOption#430d3150 text:string option:bytes = SponsoredMessageReportOption;
```

* ID : `#430d3150`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/sponsoredMessageReportOption/](https://tl.liveproto.dev/constructor/sponsoredMessageReportOption/)
* Telegram docs : [core.telegram.org/constructor/sponsoredMessageReportOption](https://core.telegram.org/constructor/sponsoredMessageReportOption)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `text` | `string` | Required | Localized description of the option |
| `option` | `bytes` | Required | Option identifier to pass to [messages.reportSponsoredMessage](../../method/messages.reportSponsoredMessage/README.md) |

## Type

[`SponsoredMessageReportOption`](../../type/SponsoredMessageReportOption/README.md)

## Related

[`messageReportOption`](../../constructor/messageReportOption/README.md) , [`sponsoredMessage`](../../constructor/sponsoredMessage/README.md) , [`messagePeerVoteInputOption`](../../constructor/messagePeerVoteInputOption/README.md) , [`reportResultChooseOption`](../../constructor/reportResultChooseOption/README.md) , [`message`](../../constructor/message/README.md) , [`dcOption`](../../constructor/dcOption/README.md) , [`draftMessage`](../../constructor/draftMessage/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
