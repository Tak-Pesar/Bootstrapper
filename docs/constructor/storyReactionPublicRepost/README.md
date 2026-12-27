[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / storyReactionPublicRepost

# storyReactionPublicRepost

A certain peer has reposted the story

```tl
storyReactionPublicRepost#cfcd0f13 peer_id:Peer story:StoryItem = StoryReaction;
```

* ID : `#cfcd0f13`
* Schema : API , Layer 233
* Added : [Layer 168](../../layer/168/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/storyReactionPublicRepost/](https://tl.liveproto.dev/constructor/storyReactionPublicRepost/)
* Telegram docs : [core.telegram.org/constructor/storyReactionPublicRepost](https://core.telegram.org/constructor/storyReactionPublicRepost)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer_id` | [`Peer`](../../type/Peer/README.md) | Required | The peer that reposted the story |
| `story` | [`StoryItem`](../../type/StoryItem/README.md) | Required | The reposted story |

## Type

[`StoryReaction`](../../type/StoryReaction/README.md)

Other constructors of this type : [`storyReaction`](../../constructor/storyReaction/README.md) , [`storyReactionPublicForward`](../../constructor/storyReactionPublicForward/README.md)

## Related

[`storyReactionPublicForward`](../../constructor/storyReactionPublicForward/README.md) , [`storyViewPublicRepost`](../../constructor/storyViewPublicRepost/README.md) , [`storyReaction`](../../constructor/storyReaction/README.md) , [`publicForwardStory`](../../constructor/publicForwardStory/README.md) , [`storyViewPublicForward`](../../constructor/storyViewPublicForward/README.md) , [`updateNewStoryReaction`](../../constructor/updateNewStoryReaction/README.md) , [`updateSentStoryReaction`](../../constructor/updateSentStoryReaction/README.md) , [`availableReaction`](../../constructor/availableReaction/README.md)

## Layer history

* [Layer 168](../../layer/168/README.md) : Added
