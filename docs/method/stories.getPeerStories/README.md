[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / getPeerStories

# stories.getPeerStories

Fetch the full active story list of a specific peer

```tl
stories.getPeerStories#2c4ada50 peer:InputPeer = stories.PeerStories;
```

* ID : `#2c4ada50`
* Schema : API , Layer 233
* Added : [Layer 164](../../layer/164/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.getPeerStories/](https://tl.liveproto.dev/method/stories.getPeerStories/)
* Telegram docs : [core.telegram.org/method/stories.getPeerStories](https://core.telegram.org/method/stories.getPeerStories)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer whose stories should be fetched |

## Result

[`stories.PeerStories`](../../type/stories.PeerStories/README.md)

Constructors that can be returned : [`stories.peerStories`](../../constructor/stories.peerStories/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`stories.getAllReadPeerStories`](../../method/stories.getAllReadPeerStories/README.md) , [`stories.togglePeerStoriesHidden`](../../method/stories.togglePeerStoriesHidden/README.md) , [`stories.getAlbumStories`](../../method/stories.getAlbumStories/README.md) , [`stories.getAllStories`](../../method/stories.getAllStories/README.md) , [`stories.getPinnedStories`](../../method/stories.getPinnedStories/README.md) , [`stories.getStoriesArchive`](../../method/stories.getStoriesArchive/README.md) , [`stories.getStoriesViews`](../../method/stories.getStoriesViews/README.md) , [`stories.getStoriesByID`](../../method/stories.getStoriesByID/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Added
