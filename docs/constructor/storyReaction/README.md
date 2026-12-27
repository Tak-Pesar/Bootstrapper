[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / storyReaction

# storyReaction

How a certain peer reacted to a story

```tl
storyReaction#6090d6d5 peer_id:Peer date:int reaction:Reaction = StoryReaction;
```

* ID : `#6090d6d5`
* Schema : API , Layer 233
* Added : [Layer 168](../../layer/168/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/storyReaction/](https://tl.liveproto.dev/constructor/storyReaction/)
* Telegram docs : [core.telegram.org/constructor/storyReaction](https://core.telegram.org/constructor/storyReaction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer_id` | [`Peer`](../../type/Peer/README.md) | Required | The peer |
| `date` | `int` | Required | Reaction date |
| `reaction` | [`Reaction`](../../type/Reaction/README.md) | Required | The reaction |

## Type

[`StoryReaction`](../../type/StoryReaction/README.md)

Other constructors of this type : [`storyReactionPublicForward`](../../constructor/storyReactionPublicForward/README.md) , [`storyReactionPublicRepost`](../../constructor/storyReactionPublicRepost/README.md)

## Related

[`storyReactionPublicForward`](../../constructor/storyReactionPublicForward/README.md) , [`storyReactionPublicRepost`](../../constructor/storyReactionPublicRepost/README.md) , [`updateNewStoryReaction`](../../constructor/updateNewStoryReaction/README.md) , [`updateSentStoryReaction`](../../constructor/updateSentStoryReaction/README.md) , [`availableReaction`](../../constructor/availableReaction/README.md) , [`foundStory`](../../constructor/foundStory/README.md) , [`messageReactions`](../../constructor/messageReactions/README.md) , [`reactionCount`](../../constructor/reactionCount/README.md)

## Layer history

* [Layer 168](../../layer/168/README.md) : Added
