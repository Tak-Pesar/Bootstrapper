[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / storyReactionPublicForward

# storyReactionPublicForward

A certain peer has forwarded the story as a message to a public chat or channel

```tl
storyReactionPublicForward#bbab2643 message:Message = StoryReaction;
```

* ID : `#bbab2643`
* Schema : API , Layer 233
* Added : [Layer 168](../../layer/168/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/storyReactionPublicForward/](https://tl.liveproto.dev/constructor/storyReactionPublicForward/)
* Telegram docs : [core.telegram.org/constructor/storyReactionPublicForward](https://core.telegram.org/constructor/storyReactionPublicForward)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `message` | [`Message`](../../type/Message/README.md) | Required | The message with the forwarded story |

## Type

[`StoryReaction`](../../type/StoryReaction/README.md)

Other constructors of this type : [`storyReaction`](../../constructor/storyReaction/README.md) , [`storyReactionPublicRepost`](../../constructor/storyReactionPublicRepost/README.md)

## Related

[`publicForwardStory`](../../constructor/publicForwardStory/README.md) , [`storyReactionPublicRepost`](../../constructor/storyReactionPublicRepost/README.md) , [`storyViewPublicForward`](../../constructor/storyViewPublicForward/README.md) , [`storyReaction`](../../constructor/storyReaction/README.md) , [`publicForwardMessage`](../../constructor/publicForwardMessage/README.md) , [`storyViewPublicRepost`](../../constructor/storyViewPublicRepost/README.md) , [`updateNewStoryReaction`](../../constructor/updateNewStoryReaction/README.md) , [`updateSentStoryReaction`](../../constructor/updateSentStoryReaction/README.md)

## Layer history

* [Layer 168](../../layer/168/README.md) : Added
