[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / deleteAlbum

# stories.deleteAlbum

Delete a story album

```tl
stories.deleteAlbum#8d3456d0 peer:InputPeer album_id:int = Bool;
```

* ID : `#8d3456d0`
* Schema : API , Layer 233
* Added : [Layer 211](../../layer/211/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.deleteAlbum/](https://tl.liveproto.dev/method/stories.deleteAlbum/)
* Telegram docs : [core.telegram.org/method/stories.deleteAlbum](https://core.telegram.org/method/stories.deleteAlbum)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Owned peer where the album is located |
| `album_id` | `int` | Required | ID of the album to delete |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`stories.createAlbum`](../../method/stories.createAlbum/README.md) , [`stories.getAlbums`](../../method/stories.getAlbums/README.md) , [`stories.reorderAlbums`](../../method/stories.reorderAlbums/README.md) , [`stories.updateAlbum`](../../method/stories.updateAlbum/README.md) , [`stories.getAlbumStories`](../../method/stories.getAlbumStories/README.md)

## Layer history

* [Layer 211](../../layer/211/README.md) : Added
