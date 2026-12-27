[Overview](../../README.md) / [Types](../../types.md) / [stories](../../types.md#stories) / AllStories

# stories.AllStories

Full list of active (or active and hidden) stories

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/stories.AllStories/](https://tl.liveproto.dev/type/stories.AllStories/)
* Telegram docs : [core.telegram.org/type/stories.AllStories](https://core.telegram.org/type/stories.AllStories)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`stories.allStoriesNotModified`](../../constructor/stories.allStoriesNotModified/README.md) | `#1158fe3e` | The list of active (or active and hidden) stories has not changed |
| [`stories.allStories`](../../constructor/stories.allStories/README.md) | `#6efc5e81` | Full list of active (or active and hidden) stories |

## Signature

```tl
stories.allStoriesNotModified#1158fe3e flags:# state:string stealth_mode:StoriesStealthMode = stories.AllStories;
stories.allStories#6efc5e81 flags:# has_more:flags.0?true count:int state:string peer_stories:Vector<PeerStories> chats:Vector<Chat> users:Vector<User> stealth_mode:StoriesStealthMode = stories.AllStories;
```

## Used by

### Returned by 1

[`stories.getAllStories`](../../method/stories.getAllStories/README.md)

## Layer history

* [Layer 160](../../layer/160/README.md) : Added
