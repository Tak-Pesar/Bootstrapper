[Overview](../../README.md) / [Types](../../types.md) / [channels](../../types.md#channels) / SponsoredMessageReportResult

# channels.SponsoredMessageReportResult

Status of the method call used to report a sponsored message

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/channels.SponsoredMessageReportResult/](https://tl.liveproto.dev/type/channels.SponsoredMessageReportResult/)
* Telegram docs : [core.telegram.org/type/channels.SponsoredMessageReportResult](https://core.telegram.org/type/channels.SponsoredMessageReportResult)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`channels.sponsoredMessageReportResultChooseOption`](../../constructor/channels.sponsoredMessageReportResultChooseOption/README.md) | `#846f9e42` | The user must choose a report option from the localized options available in options, and after selection, messages.reportSponsoredMessage must be in… |
| [`channels.sponsoredMessageReportResultAdsHidden`](../../constructor/channels.sponsoredMessageReportResultAdsHidden/README.md) | `#3e3bcf2f` | Sponsored messages were hidden for the user in all chats |
| [`channels.sponsoredMessageReportResultReported`](../../constructor/channels.sponsoredMessageReportResultReported/README.md) | `#ad798849` | The sponsored message was reported successfully |

## Signature

```tl
channels.sponsoredMessageReportResultChooseOption#846f9e42 title:string options:Vector<SponsoredMessageReportOption> = channels.SponsoredMessageReportResult;
channels.sponsoredMessageReportResultAdsHidden#3e3bcf2f = channels.SponsoredMessageReportResult;
channels.sponsoredMessageReportResultReported#ad798849 = channels.SponsoredMessageReportResult;
```

## Used by

### Returned by 1

[`messages.reportSponsoredMessage`](../../method/messages.reportSponsoredMessage/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
