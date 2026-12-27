[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputMediaAreaVenue

# inputMediaAreaVenue

Represents a location tag attached to a story, with additional venue information

```tl
inputMediaAreaVenue#b282217f coordinates:MediaAreaCoordinates query_id:long result_id:string = MediaArea;
```

* ID : `#b282217f`
* Schema : API , Layer 233
* Added : [Layer 161](../../layer/161/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputMediaAreaVenue/](https://tl.liveproto.dev/constructor/inputMediaAreaVenue/)
* Telegram docs : [core.telegram.org/constructor/inputMediaAreaVenue](https://core.telegram.org/constructor/inputMediaAreaVenue)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `coordinates` | [`MediaAreaCoordinates`](../../type/MediaAreaCoordinates/README.md) | Required | The size and location of the media area corresponding to the location sticker on top of the story media |
| `query_id` | `long` | Required | The query\_id from [messages.botResults](../../constructor/messages.botResults/README.md), see here for more info |
| `result_id` | `string` | Required | The id of the chosen result, see here for more info |

## Type

[`MediaArea`](../../type/MediaArea/README.md)

Other constructors of this type : [`mediaAreaVenue`](../../constructor/mediaAreaVenue/README.md) , [`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md) , [`mediaAreaSuggestedReaction`](../../constructor/mediaAreaSuggestedReaction/README.md) , [`mediaAreaChannelPost`](../../constructor/mediaAreaChannelPost/README.md) , [`inputMediaAreaChannelPost`](../../constructor/inputMediaAreaChannelPost/README.md) , [`mediaAreaUrl`](../../constructor/mediaAreaUrl/README.md) , [`mediaAreaWeather`](../../constructor/mediaAreaWeather/README.md) , [`mediaAreaStarGift`](../../constructor/mediaAreaStarGift/README.md)

## Related

[`inputMediaVenue`](../../constructor/inputMediaVenue/README.md) , [`mediaAreaVenue`](../../constructor/mediaAreaVenue/README.md) , [`inputMediaAreaChannelPost`](../../constructor/inputMediaAreaChannelPost/README.md) , [`inputBotInlineMessageMediaVenue`](../../constructor/inputBotInlineMessageMediaVenue/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md)

## Layer history

* [Layer 161](../../layer/161/README.md) : Added
