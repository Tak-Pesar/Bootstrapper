[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / mediaAreaGeoPoint

# mediaAreaGeoPoint

Represents a geolocation tag attached to a story

```tl
mediaAreaGeoPoint#cad5452d flags:# coordinates:MediaAreaCoordinates geo:GeoPoint address:flags.0?GeoPointAddress = MediaArea;
```

* ID : `#cad5452d`
* Schema : API , Layer 233
* Added : [Layer 161](../../layer/161/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/mediaAreaGeoPoint/](https://tl.liveproto.dev/constructor/mediaAreaGeoPoint/)
* Telegram docs : [core.telegram.org/constructor/mediaAreaGeoPoint](https://core.telegram.org/constructor/mediaAreaGeoPoint)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `coordinates` | [`MediaAreaCoordinates`](../../type/MediaAreaCoordinates/README.md) | Required | The size and position of the media area corresponding to the location sticker on top of the story media |
| `geo` | [`GeoPoint`](../../type/GeoPoint/README.md) | Required | Coordinates of the geolocation tag |
| `address` | [`GeoPointAddress`](../../type/GeoPointAddress/README.md) | Optional `flags.0` | Optional textual representation of the address |

## Type

[`MediaArea`](../../type/MediaArea/README.md)

Other constructors of this type : [`mediaAreaVenue`](../../constructor/mediaAreaVenue/README.md) , [`inputMediaAreaVenue`](../../constructor/inputMediaAreaVenue/README.md) , [`mediaAreaSuggestedReaction`](../../constructor/mediaAreaSuggestedReaction/README.md) , [`mediaAreaChannelPost`](../../constructor/mediaAreaChannelPost/README.md) , [`inputMediaAreaChannelPost`](../../constructor/inputMediaAreaChannelPost/README.md) , [`mediaAreaUrl`](../../constructor/mediaAreaUrl/README.md) , [`mediaAreaWeather`](../../constructor/mediaAreaWeather/README.md) , [`mediaAreaStarGift`](../../constructor/mediaAreaStarGift/README.md)

## Related

[`inputMediaGeoPoint`](../../constructor/inputMediaGeoPoint/README.md) , [`geoPoint`](../../constructor/geoPoint/README.md) , [`geoPointAddress`](../../constructor/geoPointAddress/README.md) , [`geoPointEmpty`](../../constructor/geoPointEmpty/README.md) , [`inputGeoPoint`](../../constructor/inputGeoPoint/README.md) , [`mediaAreaCoordinates`](../../constructor/mediaAreaCoordinates/README.md) , [`mediaAreaUrl`](../../constructor/mediaAreaUrl/README.md) , [`mediaAreaVenue`](../../constructor/mediaAreaVenue/README.md)

## Layer history

* [Layer 182](../../layer/182/README.md) : Changed
* [Layer 161](../../layer/161/README.md) : Added
