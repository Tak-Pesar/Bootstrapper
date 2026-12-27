[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / storyViewPublicForward

# storyViewPublicForward

A certain peer has forwarded the story as a message to a public chat or channel

```tl
storyViewPublicForward#9083670b flags:# blocked:flags.0?true blocked_my_stories_from:flags.1?true message:Message = StoryView;
```

* ID : `#9083670b`
* Schema : API , Layer 233
* Added : [Layer 168](../../layer/168/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/storyViewPublicForward/](https://tl.liveproto.dev/constructor/storyViewPublicForward/)
* Telegram docs : [core.telegram.org/constructor/storyViewPublicForward](https://core.telegram.org/constructor/storyViewPublicForward)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `blocked` | `true` | Flag `flags.0` | Whether we have completely blocked this user, including from viewing more of our stories |
| `blocked_my_stories_from` | `true` | Flag `flags.1` | Whether we have blocked this user from viewing more of our stories |
| `message` | [`Message`](../../type/Message/README.md) | Required | The message with the forwarded story |

## Type

[`StoryView`](../../type/StoryView/README.md)

Other constructors of this type : [`storyView`](../../constructor/storyView/README.md) , [`storyViewPublicRepost`](../../constructor/storyViewPublicRepost/README.md)

## Related

[`publicForwardStory`](../../constructor/publicForwardStory/README.md) , [`storyReactionPublicForward`](../../constructor/storyReactionPublicForward/README.md) , [`storyViewPublicRepost`](../../constructor/storyViewPublicRepost/README.md) , [`publicForwardMessage`](../../constructor/publicForwardMessage/README.md) , [`storyReactionPublicRepost`](../../constructor/storyReactionPublicRepost/README.md) , [`storyView`](../../constructor/storyView/README.md) , [`storyViews`](../../constructor/storyViews/README.md) , [`foundStory`](../../constructor/foundStory/README.md)

## Layer history

* [Layer 168](../../layer/168/README.md) : Added
