[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / storyItemSkipped

# storyItemSkipped

Represents an active story, whose full information was omitted for space and performance reasons; use [stories.getStoriesByID](../../method/stories.getStoriesByID/README.md) to fetch full info about the skipped story when and if needed

```tl
storyItemSkipped#ffadc913 flags:# close_friends:flags.8?true live:flags.9?true id:int date:int expire_date:int = StoryItem;
```

* ID : `#ffadc913`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/storyItemSkipped/](https://tl.liveproto.dev/constructor/storyItemSkipped/)
* Telegram docs : [core.telegram.org/constructor/storyItemSkipped](https://core.telegram.org/constructor/storyItemSkipped)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `close_friends` | `true` | Flag `flags.8` | Whether this story can only be viewed by our close friends, see here for more info |
| `live` | `true` | Flag `flags.9` | Whether this story is a live video stream |
| `id` | `int` | Required | Story ID |
| `date` | `int` | Required | When was the story posted |
| `expire_date` | `int` | Required | When does the story expire |

## Type

[`StoryItem`](../../type/StoryItem/README.md)

Other constructors of this type : [`storyItemDeleted`](../../constructor/storyItemDeleted/README.md) , [`storyItem`](../../constructor/storyItem/README.md)

## Related

[`storyItem`](../../constructor/storyItem/README.md) , [`storyItemDeleted`](../../constructor/storyItemDeleted/README.md) , [`foundStory`](../../constructor/foundStory/README.md) , [`recentStory`](../../constructor/recentStory/README.md) , [`storyAlbum`](../../constructor/storyAlbum/README.md) , [`storyReaction`](../../constructor/storyReaction/README.md) , [`storyView`](../../constructor/storyView/README.md) , [`storyViews`](../../constructor/storyViews/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
