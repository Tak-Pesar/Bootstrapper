[Overview](../../README.md) / [Types](../../types.md) / [stories](../../types.md#stories) / StoryReactionsList

# stories.StoryReactionsList

List of peers that reacted to a specific story

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/stories.StoryReactionsList/](https://tl.liveproto.dev/type/stories.StoryReactionsList/)
* Telegram docs : [core.telegram.org/type/stories.StoryReactionsList](https://core.telegram.org/type/stories.StoryReactionsList)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`stories.storyReactionsList`](../../constructor/stories.storyReactionsList/README.md) | `#aa5f789c` | List of peers that reacted to or intercated with a specific story |

## Signature

```tl
stories.storyReactionsList#aa5f789c flags:# count:int reactions:Vector<StoryReaction> chats:Vector<Chat> users:Vector<User> next_offset:flags.0?string = stories.StoryReactionsList;
```

## Used by

### Returned by 1

[`stories.getStoryReactionsList`](../../method/stories.getStoryReactionsList/README.md)

## Layer history

* [Layer 168](../../layer/168/README.md) : Added
