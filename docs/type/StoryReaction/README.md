[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StoryReaction

# StoryReaction

How a certain peer reacted to or interacted with a story

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StoryReaction/](https://tl.liveproto.dev/type/StoryReaction/)
* Telegram docs : [core.telegram.org/type/StoryReaction](https://core.telegram.org/type/StoryReaction)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`storyReaction`](../../constructor/storyReaction/README.md) | `#6090d6d5` | How a certain peer reacted to a story |
| [`storyReactionPublicForward`](../../constructor/storyReactionPublicForward/README.md) | `#bbab2643` | A certain peer has forwarded the story as a message to a public chat or channel |
| [`storyReactionPublicRepost`](../../constructor/storyReactionPublicRepost/README.md) | `#cfcd0f13` | A certain peer has reposted the story |

## Signature

```tl
storyReaction#6090d6d5 peer_id:Peer date:int reaction:Reaction = StoryReaction;
storyReactionPublicForward#bbab2643 message:Message = StoryReaction;
storyReactionPublicRepost#cfcd0f13 peer_id:Peer story:StoryItem = StoryReaction;
```

## Used by

### Contained in 1

[`stories.storyReactionsList`](../../constructor/stories.storyReactionsList/README.md)

## Layer history

* [Layer 168](../../layer/168/README.md) : Added
