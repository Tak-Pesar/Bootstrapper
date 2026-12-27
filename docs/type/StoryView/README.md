[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StoryView

# StoryView

Story view date and reaction information

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StoryView/](https://tl.liveproto.dev/type/StoryView/)
* Telegram docs : [core.telegram.org/type/StoryView](https://core.telegram.org/type/StoryView)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`storyView`](../../constructor/storyView/README.md) | `#b0bdeac5` | Story view date and reaction information |
| [`storyViewPublicForward`](../../constructor/storyViewPublicForward/README.md) | `#9083670b` | A certain peer has forwarded the story as a message to a public chat or channel |
| [`storyViewPublicRepost`](../../constructor/storyViewPublicRepost/README.md) | `#bd74cf49` | A certain peer has reposted the story |

## Signature

```tl
storyView#b0bdeac5 flags:# blocked:flags.0?true blocked_my_stories_from:flags.1?true user_id:long date:int reaction:flags.2?Reaction = StoryView;
storyViewPublicForward#9083670b flags:# blocked:flags.0?true blocked_my_stories_from:flags.1?true message:Message = StoryView;
storyViewPublicRepost#bd74cf49 flags:# blocked:flags.0?true blocked_my_stories_from:flags.1?true peer_id:Peer story:StoryItem = StoryView;
```

## Used by

### Contained in 1

[`stories.storyViewsList`](../../constructor/stories.storyViewsList/README.md)

## Layer history

* [Layer 160](../../layer/160/README.md) : Added
