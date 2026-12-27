[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / reorderAlbums

# stories.reorderAlbums

Reorder story albums on a profile

```tl
stories.reorderAlbums#8535fbd9 peer:InputPeer order:Vector<int> = Bool;
```

* ID : `#8535fbd9`
* Schema : API , Layer 233
* Added : [Layer 211](../../layer/211/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.reorderAlbums/](https://tl.liveproto.dev/method/stories.reorderAlbums/)
* Telegram docs : [core.telegram.org/method/stories.reorderAlbums](https://core.telegram.org/method/stories.reorderAlbums)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the albums are located |
| `order` | `Vector<int>` | Required | New order of the albums |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`stories.createAlbum`](../../method/stories.createAlbum/README.md) , [`stories.deleteAlbum`](../../method/stories.deleteAlbum/README.md) , [`stories.getAlbums`](../../method/stories.getAlbums/README.md) , [`stories.updateAlbum`](../../method/stories.updateAlbum/README.md) , [`stories.getAlbumStories`](../../method/stories.getAlbumStories/README.md)

## Layer history

* [Layer 211](../../layer/211/README.md) : Added
