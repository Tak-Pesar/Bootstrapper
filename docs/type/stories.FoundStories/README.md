[Overview](../../README.md) / [Types](../../types.md) / [stories](../../types.md#stories) / FoundStories

# stories.FoundStories

Stories found using global story search

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/stories.FoundStories/](https://tl.liveproto.dev/type/stories.FoundStories/)
* Telegram docs : [core.telegram.org/type/stories.FoundStories](https://core.telegram.org/type/stories.FoundStories)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`stories.foundStories`](../../constructor/stories.foundStories/README.md) | `#e2de7737` | Stories found using global story search |

## Signature

```tl
stories.foundStories#e2de7737 flags:# count:int stories:Vector<FoundStory> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = stories.FoundStories;
```

## Used by

### Returned by 1

[`stories.searchPosts`](../../method/stories.searchPosts/README.md)

## Layer history

* [Layer 182](../../layer/182/README.md) : Added
