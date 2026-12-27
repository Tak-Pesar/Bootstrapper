[Overview](../../README.md) / [Types](../../types.md) / [stories](../../types.md#stories) / StoryViewsList

# stories.StoryViewsList

Reaction and view counters for a story

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/stories.StoryViewsList/](https://tl.liveproto.dev/type/stories.StoryViewsList/)
* Telegram docs : [core.telegram.org/type/stories.StoryViewsList](https://core.telegram.org/type/stories.StoryViewsList)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`stories.storyViewsList`](../../constructor/stories.storyViewsList/README.md) | `#59d78fc5` | Reaction and view counters for a story |

## Signature

```tl
stories.storyViewsList#59d78fc5 flags:# count:int views_count:int forwards_count:int reactions_count:int views:Vector<StoryView> chats:Vector<Chat> users:Vector<User> next_offset:flags.0?string = stories.StoryViewsList;
```

## Used by

### Returned by 1

[`stories.getStoryViewsList`](../../method/stories.getStoryViewsList/README.md)

## Layer history

* [Layer 160](../../layer/160/README.md) : Added
