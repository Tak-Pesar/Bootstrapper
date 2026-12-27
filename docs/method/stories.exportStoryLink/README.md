[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / exportStoryLink

# stories.exportStoryLink

Generate a story deep link for a specific story

```tl
stories.exportStoryLink#7b8def20 peer:InputPeer id:int = ExportedStoryLink;
```

* ID : `#7b8def20`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.exportStoryLink/](https://tl.liveproto.dev/method/stories.exportStoryLink/)
* Telegram docs : [core.telegram.org/method/stories.exportStoryLink](https://core.telegram.org/method/stories.exportStoryLink)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the story was posted |
| `id` | `int` | Required | Story ID |

## Result

[`ExportedStoryLink`](../../type/ExportedStoryLink/README.md)

Constructors that can be returned : [`exportedStoryLink`](../../constructor/exportedStoryLink/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `STORY_ID_EMPTY` | You specified no story IDs |
| 400 | `USER_PUBLIC_MISSING` | Cannot generate a link to stories posted by a peer without a username |

## Related

[`stories.editStory`](../../method/stories.editStory/README.md) , [`stories.sendStory`](../../method/stories.sendStory/README.md) , [`stories.canSendStory`](../../method/stories.canSendStory/README.md) , [`stories.incrementStoryViews`](../../method/stories.incrementStoryViews/README.md) , [`stories.getStoryReactionsList`](../../method/stories.getStoryReactionsList/README.md) , [`stories.getStoryViewsList`](../../method/stories.getStoryViewsList/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
