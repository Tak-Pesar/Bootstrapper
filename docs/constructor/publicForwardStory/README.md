[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / publicForwardStory

# publicForwardStory

Contains info about a forward of a story as a repost by a public channel

```tl
publicForwardStory#edf3add0 peer:Peer story:StoryItem = PublicForward;
```

* ID : `#edf3add0`
* Schema : API , Layer 233
* Added : [Layer 167](../../layer/167/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/publicForwardStory/](https://tl.liveproto.dev/constructor/publicForwardStory/)
* Telegram docs : [core.telegram.org/constructor/publicForwardStory](https://core.telegram.org/constructor/publicForwardStory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | The channel that reposted the story |
| `story` | [`StoryItem`](../../type/StoryItem/README.md) | Required | The reposted story (may be different from the original story) |

## Type

[`PublicForward`](../../type/PublicForward/README.md)

Other constructors of this type : [`publicForwardMessage`](../../constructor/publicForwardMessage/README.md)

## Related

[`storyReactionPublicForward`](../../constructor/storyReactionPublicForward/README.md) , [`storyViewPublicForward`](../../constructor/storyViewPublicForward/README.md) , [`publicForwardMessage`](../../constructor/publicForwardMessage/README.md) , [`storyReactionPublicRepost`](../../constructor/storyReactionPublicRepost/README.md) , [`storyViewPublicRepost`](../../constructor/storyViewPublicRepost/README.md) , [`foundStory`](../../constructor/foundStory/README.md) , [`recentStory`](../../constructor/recentStory/README.md) , [`storyAlbum`](../../constructor/storyAlbum/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
