[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageMediaGeoLive

# messageMediaGeoLive

Indicates a live geolocation

```tl
messageMediaGeoLive#b940c666 flags:# geo:GeoPoint heading:flags.0?int period:int proximity_notification_radius:flags.1?int = MessageMedia;
```

* ID : `#b940c666`
* Schema : API , Layer 233
* Added : [Layer 72](../../layer/72/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageMediaGeoLive/](https://tl.liveproto.dev/constructor/messageMediaGeoLive/)
* Telegram docs : [core.telegram.org/constructor/messageMediaGeoLive](https://core.telegram.org/constructor/messageMediaGeoLive)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `geo` | [`GeoPoint`](../../type/GeoPoint/README.md) | Required | Geolocation |
| `heading` | `int` | Optional `flags.0` | For live locations, a direction in which the location moves, in degrees; 1-360 |
| `period` | `int` | Required | Validity period of provided geolocation |
| `proximity_notification_radius` | `int` | Optional `flags.1` | For live locations, a maximum distance to another chat member for proximity alerts, in meters (0-100000) |

## Type

[`MessageMedia`](../../type/MessageMedia/README.md)

Other constructors of this type : [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaPhoto`](../../constructor/messageMediaPhoto/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaUnsupported`](../../constructor/messageMediaUnsupported/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`messageMediaVenue`](../../constructor/messageMediaVenue/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md) , [`messageMediaInvoice`](../../constructor/messageMediaInvoice/README.md) , [`messageMediaPoll`](../../constructor/messageMediaPoll/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaStory`](../../constructor/messageMediaStory/README.md) , [`messageMediaGiveaway`](../../constructor/messageMediaGiveaway/README.md) , [`messageMediaGiveawayResults`](../../constructor/messageMediaGiveawayResults/README.md) , [`messageMediaPaidMedia`](../../constructor/messageMediaPaidMedia/README.md) , [`messageMediaToDo`](../../constructor/messageMediaToDo/README.md) , [`messageMediaVideoStream`](../../constructor/messageMediaVideoStream/README.md) , [`messageMediaWidget`](../../constructor/messageMediaWidget/README.md)

## Related

[`messageMediaGeo`](../../constructor/messageMediaGeo/README.md) , [`inputMediaGeoLive`](../../constructor/inputMediaGeoLive/README.md) , [`botInlineMessageMediaGeo`](../../constructor/botInlineMessageMediaGeo/README.md) , [`inputBotInlineMessageMediaGeo`](../../constructor/inputBotInlineMessageMediaGeo/README.md) , [`messageExtendedMedia`](../../constructor/messageExtendedMedia/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md)

## Layer history

* [Layer 120](../../layer/120/README.md) : Changed
* [Layer 72](../../layer/72/README.md) : Added
