[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / incrementStoryViews

# stories.incrementStoryViews

Increment the view counter of one or more stories

```tl
stories.incrementStoryViews#b2028afb peer:InputPeer id:Vector<int> = Bool;
```

* ID : `#b2028afb`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.incrementStoryViews/](https://tl.liveproto.dev/method/stories.incrementStoryViews/)
* Telegram docs : [core.telegram.org/method/stories.incrementStoryViews](https://core.telegram.org/method/stories.incrementStoryViews)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the stories were posted |
| `id` | `Vector<int>` | Required | IDs of the stories (maximum 200 at a time) |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `STORY_ID_EMPTY` | You specified no story IDs |

## Related

[`stories.getStoryViewsList`](../../method/stories.getStoryViewsList/README.md) , [`stories.editStory`](../../method/stories.editStory/README.md) , [`stories.sendStory`](../../method/stories.sendStory/README.md) , [`stories.canSendStory`](../../method/stories.canSendStory/README.md) , [`stories.exportStoryLink`](../../method/stories.exportStoryLink/README.md) , [`stories.getStoryReactionsList`](../../method/stories.getStoryReactionsList/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
