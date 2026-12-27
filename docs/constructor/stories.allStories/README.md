[Overview](../../README.md) / [Constructors](../../constructors.md) / [stories](../../constructors.md#stories) / allStories

# stories.allStories

Full list of active (or active and hidden) stories

```tl
stories.allStories#6efc5e81 flags:# has_more:flags.0?true count:int state:string peer_stories:Vector<PeerStories> chats:Vector<Chat> users:Vector<User> stealth_mode:StoriesStealthMode = stories.AllStories;
```

* ID : `#6efc5e81`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stories.allStories/](https://tl.liveproto.dev/constructor/stories.allStories/)
* Telegram docs : [core.telegram.org/constructor/stories.allStories](https://core.telegram.org/constructor/stories.allStories)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `has_more` | `true` | Flag `flags.0` | Whether more results can be fetched as described here |
| `count` | `int` | Required | Total number of active (or active and hidden) stories |
| `state` | `string` | Required | State to use for pagination |
| `peer_stories` | `Vector<`[`PeerStories`](../../type/PeerStories/README.md)`>` | Required | Stories |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |
| `stealth_mode` | [`StoriesStealthMode`](../../type/StoriesStealthMode/README.md) | Required | Current stealth mode information |

## Type

[`stories.AllStories`](../../type/stories.AllStories/README.md)

Other constructors of this type : [`stories.allStoriesNotModified`](../../constructor/stories.allStoriesNotModified/README.md)

## Related

[`stories.allStoriesNotModified`](../../constructor/stories.allStoriesNotModified/README.md) , [`stories.stories`](../../constructor/stories.stories/README.md) , [`stories.foundStories`](../../constructor/stories.foundStories/README.md) , [`stories.peerStories`](../../constructor/stories.peerStories/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 161](../../layer/161/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
