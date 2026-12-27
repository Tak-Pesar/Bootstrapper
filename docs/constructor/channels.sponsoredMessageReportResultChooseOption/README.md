[Overview](../../README.md) / [Constructors](../../constructors.md) / [channels](../../constructors.md#channels) / sponsoredMessageReportResultChooseOption

# channels.sponsoredMessageReportResultChooseOption

The user must choose a report option from the localized options available in options, and after selection, [messages.reportSponsoredMessage](../../method/messages.reportSponsoredMessage/README.md) must be invoked again, passing the option's option field to the option param of the method

```tl
channels.sponsoredMessageReportResultChooseOption#846f9e42 title:string options:Vector<SponsoredMessageReportOption> = channels.SponsoredMessageReportResult;
```

* ID : `#846f9e42`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channels.sponsoredMessageReportResultChooseOption/](https://tl.liveproto.dev/constructor/channels.sponsoredMessageReportResultChooseOption/)
* Telegram docs : [core.telegram.org/constructor/channels.sponsoredMessageReportResultChooseOption](https://core.telegram.org/constructor/channels.sponsoredMessageReportResultChooseOption)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `title` | `string` | Required | Title of the option selection popup |
| `options` | `Vector<`[`SponsoredMessageReportOption`](../../type/SponsoredMessageReportOption/README.md)`>` | Required | Localized list of options |

## Type

[`channels.SponsoredMessageReportResult`](../../type/channels.SponsoredMessageReportResult/README.md)

Other constructors of this type : [`channels.sponsoredMessageReportResultAdsHidden`](../../constructor/channels.sponsoredMessageReportResultAdsHidden/README.md) , [`channels.sponsoredMessageReportResultReported`](../../constructor/channels.sponsoredMessageReportResultReported/README.md)

## Related

[`channels.sponsoredMessageReportResultReported`](../../constructor/channels.sponsoredMessageReportResultReported/README.md) , [`channels.sponsoredMessageReportResultAdsHidden`](../../constructor/channels.sponsoredMessageReportResultAdsHidden/README.md) , [`channels.adminLogResults`](../../constructor/channels.adminLogResults/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
