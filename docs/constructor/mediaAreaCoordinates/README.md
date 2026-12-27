[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / mediaAreaCoordinates

# mediaAreaCoordinates

Coordinates and size of a clickable rectangular area on top of a story

```tl
mediaAreaCoordinates#cfc9e002 flags:# x:double y:double w:double h:double rotation:double radius:flags.0?double = MediaAreaCoordinates;
```

* ID : `#cfc9e002`
* Schema : API , Layer 233
* Added : [Layer 161](../../layer/161/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/mediaAreaCoordinates/](https://tl.liveproto.dev/constructor/mediaAreaCoordinates/)
* Telegram docs : [core.telegram.org/constructor/mediaAreaCoordinates](https://core.telegram.org/constructor/mediaAreaCoordinates)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `x` | `double` | Required | The abscissa of the rectangle's center, as a percentage of the media width (0-100) |
| `y` | `double` | Required | The ordinate of the rectangle's center, as a percentage of the media height (0-100) |
| `w` | `double` | Required | The width of the rectangle, as a percentage of the media width (0-100) |
| `h` | `double` | Required | The height of the rectangle, as a percentage of the media height (0-100) |
| `rotation` | `double` | Required | Clockwise rotation angle of the rectangle, in degrees (0-360) |
| `radius` | `double` | Optional `flags.0` | The radius of the rectangle corner rounding, as a percentage of the media width |

## Type

[`MediaAreaCoordinates`](../../type/MediaAreaCoordinates/README.md)

## Related

[`mediaAreaUrl`](../../constructor/mediaAreaUrl/README.md) , [`mediaAreaVenue`](../../constructor/mediaAreaVenue/README.md) , [`mediaAreaWeather`](../../constructor/mediaAreaWeather/README.md) , [`inputMediaAreaVenue`](../../constructor/inputMediaAreaVenue/README.md) , [`mediaAreaChannelPost`](../../constructor/mediaAreaChannelPost/README.md) , [`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md) , [`mediaAreaStarGift`](../../constructor/mediaAreaStarGift/README.md) , [`mediaAreaSuggestedReaction`](../../constructor/mediaAreaSuggestedReaction/README.md)

## Layer history

* [Layer 182](../../layer/182/README.md) : Changed
* [Layer 161](../../layer/161/README.md) : Added
