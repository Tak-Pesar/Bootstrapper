[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StoryAlbum

# StoryAlbum

Represents a story album

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StoryAlbum/](https://tl.liveproto.dev/type/StoryAlbum/)
* Telegram docs : [core.telegram.org/type/StoryAlbum](https://core.telegram.org/type/StoryAlbum)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`storyAlbum`](../../constructor/storyAlbum/README.md) | `#9325705a` | Represents a story album |

## Signature

```tl
storyAlbum#9325705a flags:# album_id:int title:string icon_photo:flags.0?Photo icon_video:flags.1?Document = StoryAlbum;
```

## Used by

### Returned by 2

[`stories.createAlbum`](../../method/stories.createAlbum/README.md) , [`stories.updateAlbum`](../../method/stories.updateAlbum/README.md)

### Contained in 1

[`stories.albums`](../../constructor/stories.albums/README.md)

## Layer history

* [Layer 211](../../layer/211/README.md) : Added
