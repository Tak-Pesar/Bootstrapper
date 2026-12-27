[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / storyAlbum

# storyAlbum

Represents a story album

```tl
storyAlbum#9325705a flags:# album_id:int title:string icon_photo:flags.0?Photo icon_video:flags.1?Document = StoryAlbum;
```

* ID : `#9325705a`
* Schema : API , Layer 233
* Added : [Layer 211](../../layer/211/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/storyAlbum/](https://tl.liveproto.dev/constructor/storyAlbum/)
* Telegram docs : [core.telegram.org/constructor/storyAlbum](https://core.telegram.org/constructor/storyAlbum)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `album_id` | `int` | Required | ID of the album |
| `title` | `string` | Required | Name of the album |
| `icon_photo` | [`Photo`](../../type/Photo/README.md) | Optional `flags.0` | Photo from the first story of the album, if it's a photo |
| `icon_video` | [`Document`](../../type/Document/README.md) | Optional `flags.1` | Video from the first story of the album, if it's a video |

## Type

[`StoryAlbum`](../../type/StoryAlbum/README.md)

## Related

[`foundStory`](../../constructor/foundStory/README.md) , [`recentStory`](../../constructor/recentStory/README.md) , [`storyItem`](../../constructor/storyItem/README.md) , [`storyReaction`](../../constructor/storyReaction/README.md) , [`storyView`](../../constructor/storyView/README.md) , [`storyViews`](../../constructor/storyViews/README.md) , [`updateStory`](../../constructor/updateStory/README.md) , [`exportedStoryLink`](../../constructor/exportedStoryLink/README.md)

## Layer history

* [Layer 211](../../layer/211/README.md) : Added
