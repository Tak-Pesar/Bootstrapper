[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputMediaAreaChannelPost

# inputMediaAreaChannelPost

Represents a channel post

```tl
inputMediaAreaChannelPost#2271f2bf coordinates:MediaAreaCoordinates channel:InputChannel msg_id:int = MediaArea;
```

* ID : `#2271f2bf`
* Schema : API , Layer 233
* Added : [Layer 168](../../layer/168/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputMediaAreaChannelPost/](https://tl.liveproto.dev/constructor/inputMediaAreaChannelPost/)
* Telegram docs : [core.telegram.org/constructor/inputMediaAreaChannelPost](https://core.telegram.org/constructor/inputMediaAreaChannelPost)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `coordinates` | [`MediaAreaCoordinates`](../../type/MediaAreaCoordinates/README.md) | Required | The size and location of the media area corresponding to the location sticker on top of the story media |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The channel that posted the message |
| `msg_id` | `int` | Required | ID of the channel message |

## Type

[`MediaArea`](../../type/MediaArea/README.md)

Other constructors of this type : [`mediaAreaVenue`](../../constructor/mediaAreaVenue/README.md) , [`inputMediaAreaVenue`](../../constructor/inputMediaAreaVenue/README.md) , [`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md) , [`mediaAreaSuggestedReaction`](../../constructor/mediaAreaSuggestedReaction/README.md) , [`mediaAreaChannelPost`](../../constructor/mediaAreaChannelPost/README.md) , [`mediaAreaUrl`](../../constructor/mediaAreaUrl/README.md) , [`mediaAreaWeather`](../../constructor/mediaAreaWeather/README.md) , [`mediaAreaStarGift`](../../constructor/mediaAreaStarGift/README.md)

## Related

[`mediaAreaChannelPost`](../../constructor/mediaAreaChannelPost/README.md) , [`inputMediaAreaVenue`](../../constructor/inputMediaAreaVenue/README.md) , [`inputChannel`](../../constructor/inputChannel/README.md) , [`inputChannelEmpty`](../../constructor/inputChannelEmpty/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md)

## Layer history

* [Layer 168](../../layer/168/README.md) : Added
