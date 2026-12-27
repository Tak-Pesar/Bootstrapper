[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / mediaAreaVenue

# mediaAreaVenue

Represents a location tag attached to a story, with additional venue information

```tl
mediaAreaVenue#be82db9c coordinates:MediaAreaCoordinates geo:GeoPoint title:string address:string provider:string venue_id:string venue_type:string = MediaArea;
```

* ID : `#be82db9c`
* Schema : API , Layer 233
* Added : [Layer 161](../../layer/161/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/mediaAreaVenue/](https://tl.liveproto.dev/constructor/mediaAreaVenue/)
* Telegram docs : [core.telegram.org/constructor/mediaAreaVenue](https://core.telegram.org/constructor/mediaAreaVenue)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `coordinates` | [`MediaAreaCoordinates`](../../type/MediaAreaCoordinates/README.md) | Required | The size and location of the media area corresponding to the location sticker on top of the story media |
| `geo` | [`GeoPoint`](../../type/GeoPoint/README.md) | Required | Coordinates of the venue |
| `title` | `string` | Required | Venue name |
| `address` | `string` | Required | Address |
| `provider` | `string` | Required | Venue provider: currently only "foursquare" needs to be supported |
| `venue_id` | `string` | Required | Venue ID in the provider's database |
| `venue_type` | `string` | Required | Venue type in the provider's database |

## Type

[`MediaArea`](../../type/MediaArea/README.md)

Other constructors of this type : [`inputMediaAreaVenue`](../../constructor/inputMediaAreaVenue/README.md) , [`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md) , [`mediaAreaSuggestedReaction`](../../constructor/mediaAreaSuggestedReaction/README.md) , [`mediaAreaChannelPost`](../../constructor/mediaAreaChannelPost/README.md) , [`inputMediaAreaChannelPost`](../../constructor/inputMediaAreaChannelPost/README.md) , [`mediaAreaUrl`](../../constructor/mediaAreaUrl/README.md) , [`mediaAreaWeather`](../../constructor/mediaAreaWeather/README.md) , [`mediaAreaStarGift`](../../constructor/mediaAreaStarGift/README.md)

## Related

[`inputMediaAreaVenue`](../../constructor/inputMediaAreaVenue/README.md) , [`inputMediaVenue`](../../constructor/inputMediaVenue/README.md) , [`mediaAreaCoordinates`](../../constructor/mediaAreaCoordinates/README.md) , [`mediaAreaUrl`](../../constructor/mediaAreaUrl/README.md) , [`mediaAreaWeather`](../../constructor/mediaAreaWeather/README.md) , [`messageMediaVenue`](../../constructor/messageMediaVenue/README.md) , [`mediaAreaChannelPost`](../../constructor/mediaAreaChannelPost/README.md) , [`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md)

## Layer history

* [Layer 161](../../layer/161/README.md) : Added
