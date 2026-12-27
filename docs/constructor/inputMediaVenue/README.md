[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputMediaVenue

# inputMediaVenue

Can be used to send a venue geolocation

```tl
inputMediaVenue#c13d1c11 geo_point:InputGeoPoint title:string address:string provider:string venue_id:string venue_type:string = InputMedia;
```

* ID : `#c13d1c11`
* Schema : API , Layer 233
* Added : [Layer 28](../../layer/28/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputMediaVenue/](https://tl.liveproto.dev/constructor/inputMediaVenue/)
* Telegram docs : [core.telegram.org/constructor/inputMediaVenue](https://core.telegram.org/constructor/inputMediaVenue)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `geo_point` | [`InputGeoPoint`](../../type/InputGeoPoint/README.md) | Required | Geolocation |
| `title` | `string` | Required | Venue name |
| `address` | `string` | Required | Physical address of the venue |
| `provider` | `string` | Required | Venue provider: currently only "foursquare" and "gplaces" (Google Places) need to be supported |
| `venue_id` | `string` | Required | Venue ID in the provider's database |
| `venue_type` | `string` | Required | Venue type in the provider's database |

## Type

[`InputMedia`](../../type/InputMedia/README.md)

Other constructors of this type : [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md) , [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaGeoPoint`](../../constructor/inputMediaGeoPoint/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaPhotoExternal`](../../constructor/inputMediaPhotoExternal/README.md) , [`inputMediaDocumentExternal`](../../constructor/inputMediaDocumentExternal/README.md) , [`inputMediaGame`](../../constructor/inputMediaGame/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`inputMediaGeoLive`](../../constructor/inputMediaGeoLive/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaStory`](../../constructor/inputMediaStory/README.md) , [`inputMediaWebPage`](../../constructor/inputMediaWebPage/README.md) , [`inputMediaPaidMedia`](../../constructor/inputMediaPaidMedia/README.md) , [`inputMediaTodo`](../../constructor/inputMediaTodo/README.md) , [`inputMediaStakeDice`](../../constructor/inputMediaStakeDice/README.md) , [`inputMediaWidget`](../../constructor/inputMediaWidget/README.md) , [`inputMediaWidgetId`](../../constructor/inputMediaWidgetId/README.md)

## Related

[`inputMediaAreaVenue`](../../constructor/inputMediaAreaVenue/README.md) , [`inputBotInlineMessageMediaVenue`](../../constructor/inputBotInlineMessageMediaVenue/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md) , [`inputMediaGame`](../../constructor/inputMediaGame/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md)

## Layer history

* [Layer 72](../../layer/72/README.md) : Changed
* [Layer 28](../../layer/28/README.md) : Added
