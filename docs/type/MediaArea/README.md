[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / MediaArea

# MediaArea

Represents a story media area

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/MediaArea/](https://tl.liveproto.dev/type/MediaArea/)
* Telegram docs : [core.telegram.org/type/MediaArea](https://core.telegram.org/type/MediaArea)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`mediaAreaVenue`](../../constructor/mediaAreaVenue/README.md) | `#be82db9c` | Represents a location tag attached to a story, with additional venue information |
| [`inputMediaAreaVenue`](../../constructor/inputMediaAreaVenue/README.md) | `#b282217f` | Represents a location tag attached to a story, with additional venue information |
| [`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md) | `#cad5452d` | Represents a geolocation tag attached to a story |
| [`mediaAreaSuggestedReaction`](../../constructor/mediaAreaSuggestedReaction/README.md) | `#14455871` | Represents a reaction bubble |
| [`mediaAreaChannelPost`](../../constructor/mediaAreaChannelPost/README.md) | `#770416af` | Represents a channel post |
| [`inputMediaAreaChannelPost`](../../constructor/inputMediaAreaChannelPost/README.md) | `#2271f2bf` | Represents a channel post |
| [`mediaAreaUrl`](../../constructor/mediaAreaUrl/README.md) | `#37381085` | Represents a URL media area |
| [`mediaAreaWeather`](../../constructor/mediaAreaWeather/README.md) | `#49a6549c` | Represents a weather widget |
| [`mediaAreaStarGift`](../../constructor/mediaAreaStarGift/README.md) | `#5787686d` | Represents a collectible gift |

## Signature

```tl
mediaAreaVenue#be82db9c coordinates:MediaAreaCoordinates geo:GeoPoint title:string address:string provider:string venue_id:string venue_type:string = MediaArea;
inputMediaAreaVenue#b282217f coordinates:MediaAreaCoordinates query_id:long result_id:string = MediaArea;
mediaAreaGeoPoint#cad5452d flags:# coordinates:MediaAreaCoordinates geo:GeoPoint address:flags.0?GeoPointAddress = MediaArea;
mediaAreaSuggestedReaction#14455871 flags:# dark:flags.0?true flipped:flags.1?true coordinates:MediaAreaCoordinates reaction:Reaction = MediaArea;
mediaAreaChannelPost#770416af coordinates:MediaAreaCoordinates channel_id:long msg_id:int = MediaArea;
inputMediaAreaChannelPost#2271f2bf coordinates:MediaAreaCoordinates channel:InputChannel msg_id:int = MediaArea;
mediaAreaUrl#37381085 coordinates:MediaAreaCoordinates url:string = MediaArea;
mediaAreaWeather#49a6549c coordinates:MediaAreaCoordinates emoji:string temperature_c:double color:int = MediaArea;
mediaAreaStarGift#5787686d coordinates:MediaAreaCoordinates slug:string = MediaArea;
```

## Used by

### Accepted by 3

[`stories.editStory`](../../method/stories.editStory/README.md) , [`stories.searchPosts`](../../method/stories.searchPosts/README.md) , [`stories.sendStory`](../../method/stories.sendStory/README.md)

### Contained in 1

[`storyItem`](../../constructor/storyItem/README.md)

## Layer history

* [Layer 161](../../layer/161/README.md) : Added
