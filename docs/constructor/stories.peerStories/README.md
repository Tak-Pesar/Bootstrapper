[Overview](../../README.md) / [Constructors](../../constructors.md) / [stories](../../constructors.md#stories) / peerStories

# stories.peerStories

Active story list of a specific peer

```tl
stories.peerStories#cae68768 stories:PeerStories chats:Vector<Chat> users:Vector<User> = stories.PeerStories;
```

* ID : `#cae68768`
* Schema : API , Layer 233
* Added : [Layer 164](../../layer/164/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stories.peerStories/](https://tl.liveproto.dev/constructor/stories.peerStories/)
* Telegram docs : [core.telegram.org/constructor/stories.peerStories](https://core.telegram.org/constructor/stories.peerStories)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `stories` | [`PeerStories`](../../type/PeerStories/README.md) | Required | Stories |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`stories.PeerStories`](../../type/stories.PeerStories/README.md)

## Related

[`stories.stories`](../../constructor/stories.stories/README.md) , [`stories.allStories`](../../constructor/stories.allStories/README.md) , [`stories.foundStories`](../../constructor/stories.foundStories/README.md) , [`stories.allStoriesNotModified`](../../constructor/stories.allStoriesNotModified/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Added
