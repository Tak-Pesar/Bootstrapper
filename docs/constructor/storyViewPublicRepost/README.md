[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / storyViewPublicRepost

# storyViewPublicRepost

A certain peer has reposted the story

```tl
storyViewPublicRepost#bd74cf49 flags:# blocked:flags.0?true blocked_my_stories_from:flags.1?true peer_id:Peer story:StoryItem = StoryView;
```

* ID : `#bd74cf49`
* Schema : API , Layer 233
* Added : [Layer 168](../../layer/168/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/storyViewPublicRepost/](https://tl.liveproto.dev/constructor/storyViewPublicRepost/)
* Telegram docs : [core.telegram.org/constructor/storyViewPublicRepost](https://core.telegram.org/constructor/storyViewPublicRepost)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `blocked` | `true` | Flag `flags.0` | Whether we have completely blocked this user, including from viewing more of our stories |
| `blocked_my_stories_from` | `true` | Flag `flags.1` | Whether we have blocked this user from viewing more of our stories |
| `peer_id` | [`Peer`](../../type/Peer/README.md) | Required | The peer that reposted the story |
| `story` | [`StoryItem`](../../type/StoryItem/README.md) | Required | The reposted story |

## Type

[`StoryView`](../../type/StoryView/README.md)

Other constructors of this type : [`storyView`](../../constructor/storyView/README.md) , [`storyViewPublicForward`](../../constructor/storyViewPublicForward/README.md)

## Related

[`storyReactionPublicRepost`](../../constructor/storyReactionPublicRepost/README.md) , [`storyViewPublicForward`](../../constructor/storyViewPublicForward/README.md) , [`publicForwardStory`](../../constructor/publicForwardStory/README.md) , [`storyReactionPublicForward`](../../constructor/storyReactionPublicForward/README.md) , [`storyView`](../../constructor/storyView/README.md) , [`storyViews`](../../constructor/storyViews/README.md) , [`foundStory`](../../constructor/foundStory/README.md) , [`recentStory`](../../constructor/recentStory/README.md)

## Layer history

* [Layer 168](../../layer/168/README.md) : Added
