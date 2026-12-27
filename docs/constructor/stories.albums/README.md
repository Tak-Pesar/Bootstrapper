[Overview](../../README.md) / [Constructors](../../constructors.md) / [stories](../../constructors.md#stories) / albums

# stories.albums

Story albums

```tl
stories.albums#c3987a3a hash:long albums:Vector<StoryAlbum> = stories.Albums;
```

* ID : `#c3987a3a`
* Schema : API , Layer 233
* Added : [Layer 211](../../layer/211/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stories.albums/](https://tl.liveproto.dev/constructor/stories.albums/)
* Telegram docs : [core.telegram.org/constructor/stories.albums](https://core.telegram.org/constructor/stories.albums)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash to pass to [stories.getAlbums](../../method/stories.getAlbums/README.md) to avoid returning any results if they haven't changed |
| `albums` | `Vector<`[`StoryAlbum`](../../type/StoryAlbum/README.md)`>` | Required | The albums |

## Type

[`stories.Albums`](../../type/stories.Albums/README.md)

Other constructors of this type : [`stories.albumsNotModified`](../../constructor/stories.albumsNotModified/README.md)

## Related

[`stories.albumsNotModified`](../../constructor/stories.albumsNotModified/README.md)

## Layer history

* [Layer 211](../../layer/211/README.md) : Added
