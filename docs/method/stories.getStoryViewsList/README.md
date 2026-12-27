[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / getStoryViewsList

# stories.getStoryViewsList

Obtain the list of users that have viewed a specific story we posted

```tl
stories.getStoryViewsList#7ed23c57 flags:# just_contacts:flags.0?true reactions_first:flags.2?true forwards_first:flags.3?true peer:InputPeer q:flags.1?string id:int offset:string limit:int = stories.StoryViewsList;
```

* ID : `#7ed23c57`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.getStoryViewsList/](https://tl.liveproto.dev/method/stories.getStoryViewsList/)
* Telegram docs : [core.telegram.org/method/stories.getStoryViewsList](https://core.telegram.org/method/stories.getStoryViewsList)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `just_contacts` | `true` | Flag `flags.0` | Whether to only fetch view reaction/views made by our contacts |
| `reactions_first` | `true` | Flag `flags.2` | Whether to return [storyView](../../constructor/storyView/README.md) info about users that reacted to the story (i.e. if set, the server will first sort results by view date as usual, and then also additionally sort the list by putting [storyViews](../../constructor/storyViews/README.md) with an associated reaction first in the list). Ignored if forwards\_first is set |
| `forwards_first` | `true` | Flag `flags.3` | If set, returns forwards and reposts first, then reactions, then other views; otherwise returns interactions sorted just by interaction date |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the story was posted |
| `q` | `string` | Optional `flags.1` | Search for specific peers |
| `id` | `int` | Required | Story ID |
| `offset` | `string` | Required | Offset for pagination, obtained from [stories.storyViewsList](../../constructor/stories.storyViewsList/README.md).next\_offset |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`stories.StoryViewsList`](../../type/stories.StoryViewsList/README.md)

Constructors that can be returned : [`stories.storyViewsList`](../../constructor/stories.storyViewsList/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `STORY_ID_INVALID` | The specified story ID is invalid |

## Related

[`stories.getStoryReactionsList`](../../method/stories.getStoryReactionsList/README.md) , [`stories.incrementStoryViews`](../../method/stories.incrementStoryViews/README.md) , [`stories.editStory`](../../method/stories.editStory/README.md) , [`stories.sendStory`](../../method/stories.sendStory/README.md) , [`stories.canSendStory`](../../method/stories.canSendStory/README.md) , [`stories.exportStoryLink`](../../method/stories.exportStoryLink/README.md)

## Layer history

* [Layer 168](../../layer/168/README.md) : Changed
* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 161](../../layer/161/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
