[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / reportSponsoredMessage

# messages.reportSponsoredMessage

Report a sponsored message , see here for more info on the full flow

```tl
messages.reportSponsoredMessage#12cbf0c4 random_id:bytes option:bytes = channels.SponsoredMessageReportResult;
```

* ID : `#12cbf0c4`
* Schema : API , Layer 233
* Added : [Layer 192](../../layer/192/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.reportSponsoredMessage/](https://tl.liveproto.dev/method/messages.reportSponsoredMessage/)
* Telegram docs : [core.telegram.org/method/messages.reportSponsoredMessage](https://core.telegram.org/method/messages.reportSponsoredMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `random_id` | `bytes` | Required | The ad's unique ID. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `option` | `bytes` | Required | Chosen report option, initially an empty string, see here for more info on the full flow |

## Result

[`channels.SponsoredMessageReportResult`](../../type/channels.SponsoredMessageReportResult/README.md)

Constructors that can be returned : [`channels.sponsoredMessageReportResultChooseOption`](../../constructor/channels.sponsoredMessageReportResultChooseOption/README.md) , [`channels.sponsoredMessageReportResultAdsHidden`](../../constructor/channels.sponsoredMessageReportResultAdsHidden/README.md) , [`channels.sponsoredMessageReportResultReported`](../../constructor/channels.sponsoredMessageReportResultReported/README.md)

## Related

[`messages.clickSponsoredMessage`](../../method/messages.clickSponsoredMessage/README.md) , [`messages.getSponsoredMessages`](../../method/messages.getSponsoredMessages/README.md) , [`messages.viewSponsoredMessage`](../../method/messages.viewSponsoredMessage/README.md) , [`messages.reportMessagesDelivery`](../../method/messages.reportMessagesDelivery/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md)

## Layer history

* [Layer 201](../../layer/201/README.md) : Changed
* [Layer 192](../../layer/192/README.md) : Added
