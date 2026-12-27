[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / getAlbums

# stories.getAlbums

Get story albums created by a peer

```tl
stories.getAlbums#25b3eac7 peer:InputPeer hash:long = stories.Albums;
```

* ID : `#25b3eac7`
* Schema : API , Layer 233
* Added : [Layer 211](../../layer/211/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.getAlbums/](https://tl.liveproto.dev/method/stories.getAlbums/)
* Telegram docs : [core.telegram.org/method/stories.getAlbums](https://core.telegram.org/method/stories.getAlbums)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer |
| `hash` | `long` | Required | The hash from a previously returned [stories.albums](../../constructor/stories.albums/README.md), to avoid returning any results if they haven't changed |

## Result

[`stories.Albums`](../../type/stories.Albums/README.md)

Constructors that can be returned : [`stories.albumsNotModified`](../../constructor/stories.albumsNotModified/README.md) , [`stories.albums`](../../constructor/stories.albums/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`stories.getAlbumStories`](../../method/stories.getAlbumStories/README.md) , [`stories.createAlbum`](../../method/stories.createAlbum/README.md) , [`stories.deleteAlbum`](../../method/stories.deleteAlbum/README.md) , [`stories.reorderAlbums`](../../method/stories.reorderAlbums/README.md) , [`stories.updateAlbum`](../../method/stories.updateAlbum/README.md)

## Layer history

* [Layer 211](../../layer/211/README.md) : Added
