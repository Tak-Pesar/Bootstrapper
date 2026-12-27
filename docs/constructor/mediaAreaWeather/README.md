[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / mediaAreaWeather

# mediaAreaWeather

Represents a weather widget

```tl
mediaAreaWeather#49a6549c coordinates:MediaAreaCoordinates emoji:string temperature_c:double color:int = MediaArea;
```

* ID : `#49a6549c`
* Schema : API , Layer 233
* Added : [Layer 185](../../layer/185/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/mediaAreaWeather/](https://tl.liveproto.dev/constructor/mediaAreaWeather/)
* Telegram docs : [core.telegram.org/constructor/mediaAreaWeather](https://core.telegram.org/constructor/mediaAreaWeather)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `coordinates` | [`MediaAreaCoordinates`](../../type/MediaAreaCoordinates/README.md) | Required | The size and location of the media area corresponding to the widget on top of the story media |
| `emoji` | `string` | Required | Weather emoji, should be rendered as an animated emoji |
| `temperature_c` | `double` | Required | Temperature in degrees Celsius |
| `color` | `int` | Required | ARGB background color |

## Type

[`MediaArea`](../../type/MediaArea/README.md)

Other constructors of this type : [`mediaAreaVenue`](../../constructor/mediaAreaVenue/README.md) , [`inputMediaAreaVenue`](../../constructor/inputMediaAreaVenue/README.md) , [`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md) , [`mediaAreaSuggestedReaction`](../../constructor/mediaAreaSuggestedReaction/README.md) , [`mediaAreaChannelPost`](../../constructor/mediaAreaChannelPost/README.md) , [`inputMediaAreaChannelPost`](../../constructor/inputMediaAreaChannelPost/README.md) , [`mediaAreaUrl`](../../constructor/mediaAreaUrl/README.md) , [`mediaAreaStarGift`](../../constructor/mediaAreaStarGift/README.md)

## Related

[`mediaAreaCoordinates`](../../constructor/mediaAreaCoordinates/README.md) , [`mediaAreaUrl`](../../constructor/mediaAreaUrl/README.md) , [`mediaAreaVenue`](../../constructor/mediaAreaVenue/README.md) , [`inputMediaAreaVenue`](../../constructor/inputMediaAreaVenue/README.md) , [`mediaAreaChannelPost`](../../constructor/mediaAreaChannelPost/README.md) , [`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md) , [`mediaAreaStarGift`](../../constructor/mediaAreaStarGift/README.md) , [`mediaAreaSuggestedReaction`](../../constructor/mediaAreaSuggestedReaction/README.md)

## Layer history

* [Layer 185](../../layer/185/README.md) : Added
