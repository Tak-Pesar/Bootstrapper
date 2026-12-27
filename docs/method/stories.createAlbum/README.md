[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / createAlbum

# stories.createAlbum

Creates a story album

```tl
stories.createAlbum#a36396e5 peer:InputPeer title:string stories:Vector<int> = StoryAlbum;
```

* ID : `#a36396e5`
* Schema : API , Layer 233
* Added : [Layer 211](../../layer/211/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.createAlbum/](https://tl.liveproto.dev/method/stories.createAlbum/)
* Telegram docs : [core.telegram.org/method/stories.createAlbum](https://core.telegram.org/method/stories.createAlbum)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The owned peer where to create the album |
| `title` | `string` | Required | Album name |
| `stories` | `Vector<int>` | Required | Stories to add to the album |

## Result

[`StoryAlbum`](../../type/StoryAlbum/README.md)

Constructors that can be returned : [`storyAlbum`](../../constructor/storyAlbum/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`stories.deleteAlbum`](../../method/stories.deleteAlbum/README.md) , [`stories.getAlbums`](../../method/stories.getAlbums/README.md) , [`stories.reorderAlbums`](../../method/stories.reorderAlbums/README.md) , [`stories.updateAlbum`](../../method/stories.updateAlbum/README.md) , [`stories.getAlbumStories`](../../method/stories.getAlbumStories/README.md)

## Layer history

* [Layer 211](../../layer/211/README.md) : Added
