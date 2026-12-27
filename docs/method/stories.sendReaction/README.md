[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / sendReaction

# stories.sendReaction

React to a story

```tl
stories.sendReaction#7fd736b2 flags:# add_to_recent:flags.0?true peer:InputPeer story_id:int reaction:Reaction = Updates;
```

* ID : `#7fd736b2`
* Schema : API , Layer 233
* Added : [Layer 161](../../layer/161/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.sendReaction/](https://tl.liveproto.dev/method/stories.sendReaction/)
* Telegram docs : [core.telegram.org/method/stories.sendReaction](https://core.telegram.org/method/stories.sendReaction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `add_to_recent` | `true` | Flag `flags.0` | Whether to add this reaction to the recent reactions list |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer that sent the story |
| `story_id` | `int` | Required | ID of the story to react to |
| `reaction` | [`Reaction`](../../type/Reaction/README.md) | Required | Reaction |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `REACTION_INVALID` | The specified reaction is invalid |
| 400 | `STORIES_NEVER_CREATED` | This peer hasn't ever posted any stories |
| 400 | `STORY_ID_EMPTY` | You specified no story IDs |
| 400 | `STORY_ID_INVALID` | The specified story ID is invalid |

## Related

[`stories.getStoryReactionsList`](../../method/stories.getStoryReactionsList/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 161](../../layer/161/README.md) : Added
