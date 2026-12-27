[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / mediaAreaChannelPost

# mediaAreaChannelPost

Represents a channel post

```tl
mediaAreaChannelPost#770416af coordinates:MediaAreaCoordinates channel_id:long msg_id:int = MediaArea;
```

* ID : `#770416af`
* Schema : API , Layer 233
* Added : [Layer 168](../../layer/168/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/mediaAreaChannelPost/](https://tl.liveproto.dev/constructor/mediaAreaChannelPost/)
* Telegram docs : [core.telegram.org/constructor/mediaAreaChannelPost](https://core.telegram.org/constructor/mediaAreaChannelPost)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `coordinates` | [`MediaAreaCoordinates`](../../type/MediaAreaCoordinates/README.md) | Required | The size and location of the media area corresponding to the location sticker on top of the story media |
| `channel_id` | `long` | Required | The channel that posted the message |
| `msg_id` | `int` | Required | ID of the channel message |

## Type

[`MediaArea`](../../type/MediaArea/README.md)

Other constructors of this type : [`mediaAreaVenue`](../../constructor/mediaAreaVenue/README.md) , [`inputMediaAreaVenue`](../../constructor/inputMediaAreaVenue/README.md) , [`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md) , [`mediaAreaSuggestedReaction`](../../constructor/mediaAreaSuggestedReaction/README.md) , [`inputMediaAreaChannelPost`](../../constructor/inputMediaAreaChannelPost/README.md) , [`mediaAreaUrl`](../../constructor/mediaAreaUrl/README.md) , [`mediaAreaWeather`](../../constructor/mediaAreaWeather/README.md) , [`mediaAreaStarGift`](../../constructor/mediaAreaStarGift/README.md)

## Related

[`inputMediaAreaChannelPost`](../../constructor/inputMediaAreaChannelPost/README.md) , [`mediaAreaCoordinates`](../../constructor/mediaAreaCoordinates/README.md) , [`mediaAreaUrl`](../../constructor/mediaAreaUrl/README.md) , [`mediaAreaVenue`](../../constructor/mediaAreaVenue/README.md) , [`mediaAreaWeather`](../../constructor/mediaAreaWeather/README.md) , [`inputMediaAreaVenue`](../../constructor/inputMediaAreaVenue/README.md) , [`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md) , [`mediaAreaStarGift`](../../constructor/mediaAreaStarGift/README.md)

## Layer history

* [Layer 168](../../layer/168/README.md) : Added
