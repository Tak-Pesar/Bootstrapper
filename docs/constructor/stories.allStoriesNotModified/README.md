[Overview](../../README.md) / [Constructors](../../constructors.md) / [stories](../../constructors.md#stories) / allStoriesNotModified

# stories.allStoriesNotModified

The list of active (or active and hidden) stories has not changed

```tl
stories.allStoriesNotModified#1158fe3e flags:# state:string stealth_mode:StoriesStealthMode = stories.AllStories;
```

* ID : `#1158fe3e`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stories.allStoriesNotModified/](https://tl.liveproto.dev/constructor/stories.allStoriesNotModified/)
* Telegram docs : [core.telegram.org/constructor/stories.allStoriesNotModified](https://core.telegram.org/constructor/stories.allStoriesNotModified)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `state` | `string` | Required | State to use to ask for updates |
| `stealth_mode` | [`StoriesStealthMode`](../../type/StoriesStealthMode/README.md) | Required | Current stealth mode information |

## Type

[`stories.AllStories`](../../type/stories.AllStories/README.md)

Other constructors of this type : [`stories.allStories`](../../constructor/stories.allStories/README.md)

## Related

[`stories.albumsNotModified`](../../constructor/stories.albumsNotModified/README.md) , [`stories.allStories`](../../constructor/stories.allStories/README.md) , [`stories.stories`](../../constructor/stories.stories/README.md) , [`stories.foundStories`](../../constructor/stories.foundStories/README.md) , [`stories.peerStories`](../../constructor/stories.peerStories/README.md)

## Layer history

* [Layer 161](../../layer/161/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
