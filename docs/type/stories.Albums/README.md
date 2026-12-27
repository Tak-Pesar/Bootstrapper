[Overview](../../README.md) / [Types](../../types.md) / [stories](../../types.md#stories) / Albums

# stories.Albums

Represents a list of story albums

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/stories.Albums/](https://tl.liveproto.dev/type/stories.Albums/)
* Telegram docs : [core.telegram.org/type/stories.Albums](https://core.telegram.org/type/stories.Albums)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`stories.albumsNotModified`](../../constructor/stories.albumsNotModified/README.md) | `#564edaeb` | The story album list hasn't changed |
| [`stories.albums`](../../constructor/stories.albums/README.md) | `#c3987a3a` | Story albums |

## Signature

```tl
stories.albumsNotModified#564edaeb = stories.Albums;
stories.albums#c3987a3a hash:long albums:Vector<StoryAlbum> = stories.Albums;
```

## Used by

### Returned by 1

[`stories.getAlbums`](../../method/stories.getAlbums/README.md)

## Layer history

* [Layer 211](../../layer/211/README.md) : Added
