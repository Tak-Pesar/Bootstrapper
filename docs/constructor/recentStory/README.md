[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / recentStory

# recentStory

Summary of a peer's active stories , embedded in user.stories\_max\_id and channel.stories\_max\_id and returned by [stories.getPeerMaxIDs](../../method/stories.getPeerMaxIDs/README.md)

```tl
recentStory#711d692d flags:# live:flags.0?true max_id:flags.1?int = RecentStory;
```

* ID : `#711d692d`
* Schema : API , Layer 233
* Added : [Layer 217](../../layer/217/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/recentStory/](https://tl.liveproto.dev/constructor/recentStory/)
* Telegram docs : [core.telegram.org/constructor/recentStory](https://core.telegram.org/constructor/recentStory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `live` | `true` | Flag `flags.0` | Whether the peer is currently broadcasting a live story |
| `max_id` | `int` | Optional `flags.1` | If live is set, ID of the peer's active live story ; otherwise, ID of the peer's maximum active story |

## Type

[`RecentStory`](../../type/RecentStory/README.md)

## Related

[`foundStory`](../../constructor/foundStory/README.md) , [`storyAlbum`](../../constructor/storyAlbum/README.md) , [`storyItem`](../../constructor/storyItem/README.md) , [`storyReaction`](../../constructor/storyReaction/README.md) , [`storyView`](../../constructor/storyView/README.md) , [`storyViews`](../../constructor/storyViews/README.md) , [`updateStory`](../../constructor/updateStory/README.md) , [`channelParticipantsRecent`](../../constructor/channelParticipantsRecent/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Added
