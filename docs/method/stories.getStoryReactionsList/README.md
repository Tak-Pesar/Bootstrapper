[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / getStoryReactionsList

# stories.getStoryReactionsList

Get the reaction and interaction list of a story posted to a channel, along with the sender of each reaction

```tl
stories.getStoryReactionsList#b9b2881f flags:# forwards_first:flags.2?true peer:InputPeer id:int reaction:flags.0?Reaction offset:flags.1?string limit:int = stories.StoryReactionsList;
```

* ID : `#b9b2881f`
* Schema : API , Layer 233
* Added : [Layer 168](../../layer/168/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.getStoryReactionsList/](https://tl.liveproto.dev/method/stories.getStoryReactionsList/)
* Telegram docs : [core.telegram.org/method/stories.getStoryReactionsList](https://core.telegram.org/method/stories.getStoryReactionsList)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `forwards_first` | `true` | Flag `flags.2` | If set, returns forwards and reposts first, then reactions, then other views; otherwise returns interactions sorted just by interaction date |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Channel |
| `id` | `int` | Required | Story ID |
| `reaction` | [`Reaction`](../../type/Reaction/README.md) | Optional `flags.0` | Get only reactions of this type |
| `offset` | `string` | Optional `flags.1` | Offset for pagination (taken from the next\_offset field of the returned [stories.StoryReactionsList](../../type/stories.StoryReactionsList/README.md)); empty in the first request |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`stories.StoryReactionsList`](../../type/stories.StoryReactionsList/README.md)

Constructors that can be returned : [`stories.storyReactionsList`](../../constructor/stories.storyReactionsList/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`stories.getStoryViewsList`](../../method/stories.getStoryViewsList/README.md) , [`stories.editStory`](../../method/stories.editStory/README.md) , [`stories.sendReaction`](../../method/stories.sendReaction/README.md) , [`stories.sendStory`](../../method/stories.sendStory/README.md) , [`stories.canSendStory`](../../method/stories.canSendStory/README.md) , [`stories.exportStoryLink`](../../method/stories.exportStoryLink/README.md) , [`stories.incrementStoryViews`](../../method/stories.incrementStoryViews/README.md)

## Layer history

* [Layer 168](../../layer/168/README.md) : Added
