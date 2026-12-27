[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / searchPosts

# stories.searchPosts

Globally search for stories using a hashtag or a location media area, see here for more info on the full flow

```tl
stories.searchPosts#d1810907 flags:# hashtag:flags.0?string area:flags.1?MediaArea peer:flags.2?InputPeer offset:string limit:int = stories.FoundStories;
```

* ID : `#d1810907`
* Schema : API , Layer 233
* Added : [Layer 182](../../layer/182/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.searchPosts/](https://tl.liveproto.dev/method/stories.searchPosts/)
* Telegram docs : [core.telegram.org/method/stories.searchPosts](https://core.telegram.org/method/stories.searchPosts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `hashtag` | `string` | Optional `flags.0` | Hashtag (without the \#) |
| `area` | [`MediaArea`](../../type/MediaArea/README.md) | Optional `flags.1` | A [mediaAreaGeoPoint](../../constructor/mediaAreaGeoPoint/README.md) or a [mediaAreaVenue](../../constructor/mediaAreaVenue/README.md). Note [mediaAreaGeoPoint](../../constructor/mediaAreaGeoPoint/README.md) areas may be searched only if they have an associated address |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.2` | If set, returns only stories posted by this peer |
| `offset` | `string` | Required | Offset for pagination: initially an empty string, then the next\_offset from the previously returned [stories.foundStories](../../constructor/stories.foundStories/README.md) |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`stories.FoundStories`](../../type/stories.FoundStories/README.md)

Constructors that can be returned : [`stories.foundStories`](../../constructor/stories.foundStories/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `HASHTAG_INVALID` | The specified hashtag is invalid |

## Layer history

* [Layer 192](../../layer/192/README.md) : Changed
* [Layer 182](../../layer/182/README.md) : Added
