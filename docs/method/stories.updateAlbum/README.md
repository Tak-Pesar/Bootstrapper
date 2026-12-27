[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / updateAlbum

# stories.updateAlbum

Rename a story albums , or add, delete or reorder stories in it

```tl
stories.updateAlbum#5e5259b6 flags:# peer:InputPeer album_id:int title:flags.0?string delete_stories:flags.1?Vector<int> add_stories:flags.2?Vector<int> order:flags.3?Vector<int> = StoryAlbum;
```

* ID : `#5e5259b6`
* Schema : API , Layer 233
* Added : [Layer 211](../../layer/211/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.updateAlbum/](https://tl.liveproto.dev/method/stories.updateAlbum/)
* Telegram docs : [core.telegram.org/method/stories.updateAlbum](https://core.telegram.org/method/stories.updateAlbum)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the album is posted |
| `album_id` | `int` | Required | Album ID |
| `title` | `string` | Optional `flags.0` | New album title |
| `delete_stories` | `Vector<int>` | Optional `flags.1` | If set, deletes the specified stories from the album |
| `add_stories` | `Vector<int>` | Optional `flags.2` | If set, adds the specified stories to the album |
| `order` | `Vector<int>` | Optional `flags.3` | If set, reorders the stories in the album by their IDs |

## Result

[`StoryAlbum`](../../type/StoryAlbum/README.md)

Constructors that can be returned : [`storyAlbum`](../../constructor/storyAlbum/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`stories.createAlbum`](../../method/stories.createAlbum/README.md) , [`stories.deleteAlbum`](../../method/stories.deleteAlbum/README.md) , [`stories.getAlbums`](../../method/stories.getAlbums/README.md) , [`stories.reorderAlbums`](../../method/stories.reorderAlbums/README.md) , [`stories.getAlbumStories`](../../method/stories.getAlbumStories/README.md)

## Layer history

* [Layer 211](../../layer/211/README.md) : Added
