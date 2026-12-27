[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageMediaVenue

# messageMediaVenue

Venue

```tl
messageMediaVenue#2ec0533f geo:GeoPoint title:string address:string provider:string venue_id:string venue_type:string = MessageMedia;
```

* ID : `#2ec0533f`
* Schema : API , Layer 233
* Added : [Layer 28](../../layer/28/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageMediaVenue/](https://tl.liveproto.dev/constructor/messageMediaVenue/)
* Telegram docs : [core.telegram.org/constructor/messageMediaVenue](https://core.telegram.org/constructor/messageMediaVenue)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `geo` | [`GeoPoint`](../../type/GeoPoint/README.md) | Required | Geolocation of venue |
| `title` | `string` | Required | Venue name |
| `address` | `string` | Required | Address |
| `provider` | `string` | Required | Venue provider: currently only "foursquare" and "gplaces" (Google Places) need to be supported |
| `venue_id` | `string` | Required | Venue ID in the provider's database |
| `venue_type` | `string` | Required | Venue type in the provider's database |

## Type

[`MessageMedia`](../../type/MessageMedia/README.md)

Other constructors of this type : [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaPhoto`](../../constructor/messageMediaPhoto/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaUnsupported`](../../constructor/messageMediaUnsupported/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md) , [`messageMediaInvoice`](../../constructor/messageMediaInvoice/README.md) , [`messageMediaGeoLive`](../../constructor/messageMediaGeoLive/README.md) , [`messageMediaPoll`](../../constructor/messageMediaPoll/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaStory`](../../constructor/messageMediaStory/README.md) , [`messageMediaGiveaway`](../../constructor/messageMediaGiveaway/README.md) , [`messageMediaGiveawayResults`](../../constructor/messageMediaGiveawayResults/README.md) , [`messageMediaPaidMedia`](../../constructor/messageMediaPaidMedia/README.md) , [`messageMediaToDo`](../../constructor/messageMediaToDo/README.md) , [`messageMediaVideoStream`](../../constructor/messageMediaVideoStream/README.md) , [`messageMediaWidget`](../../constructor/messageMediaWidget/README.md)

## Related

[`botInlineMessageMediaVenue`](../../constructor/botInlineMessageMediaVenue/README.md) , [`inputBotInlineMessageMediaVenue`](../../constructor/inputBotInlineMessageMediaVenue/README.md) , [`inputMediaVenue`](../../constructor/inputMediaVenue/README.md) , [`mediaAreaVenue`](../../constructor/mediaAreaVenue/README.md) , [`messageExtendedMedia`](../../constructor/messageExtendedMedia/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md)

## Layer history

* [Layer 72](../../layer/72/README.md) : Changed
* [Layer 28](../../layer/28/README.md) : Added
