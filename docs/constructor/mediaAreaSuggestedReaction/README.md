[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / mediaAreaSuggestedReaction

# mediaAreaSuggestedReaction

Represents a reaction bubble

```tl
mediaAreaSuggestedReaction#14455871 flags:# dark:flags.0?true flipped:flags.1?true coordinates:MediaAreaCoordinates reaction:Reaction = MediaArea;
```

* ID : `#14455871`
* Schema : API , Layer 233
* Added : [Layer 164](../../layer/164/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/mediaAreaSuggestedReaction/](https://tl.liveproto.dev/constructor/mediaAreaSuggestedReaction/)
* Telegram docs : [core.telegram.org/constructor/mediaAreaSuggestedReaction](https://core.telegram.org/constructor/mediaAreaSuggestedReaction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `dark` | `true` | Flag `flags.0` | Whether the reaction bubble has a dark background |
| `flipped` | `true` | Flag `flags.1` | Whether the reaction bubble is mirrored (see here for more info) |
| `coordinates` | [`MediaAreaCoordinates`](../../type/MediaAreaCoordinates/README.md) | Required | The coordinates of the media area corresponding to the reaction button |
| `reaction` | [`Reaction`](../../type/Reaction/README.md) | Required | The reaction that should be sent when this area is clicked |

## Type

[`MediaArea`](../../type/MediaArea/README.md)

Other constructors of this type : [`mediaAreaVenue`](../../constructor/mediaAreaVenue/README.md) , [`inputMediaAreaVenue`](../../constructor/inputMediaAreaVenue/README.md) , [`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md) , [`mediaAreaChannelPost`](../../constructor/mediaAreaChannelPost/README.md) , [`inputMediaAreaChannelPost`](../../constructor/inputMediaAreaChannelPost/README.md) , [`mediaAreaUrl`](../../constructor/mediaAreaUrl/README.md) , [`mediaAreaWeather`](../../constructor/mediaAreaWeather/README.md) , [`mediaAreaStarGift`](../../constructor/mediaAreaStarGift/README.md)

## Related

[`mediaAreaCoordinates`](../../constructor/mediaAreaCoordinates/README.md) , [`mediaAreaUrl`](../../constructor/mediaAreaUrl/README.md) , [`mediaAreaVenue`](../../constructor/mediaAreaVenue/README.md) , [`mediaAreaWeather`](../../constructor/mediaAreaWeather/README.md) , [`inputMediaAreaVenue`](../../constructor/inputMediaAreaVenue/README.md) , [`mediaAreaChannelPost`](../../constructor/mediaAreaChannelPost/README.md) , [`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md) , [`mediaAreaStarGift`](../../constructor/mediaAreaStarGift/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Added
