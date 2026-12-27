[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / storyView

# storyView

Story view date and reaction information

```tl
storyView#b0bdeac5 flags:# blocked:flags.0?true blocked_my_stories_from:flags.1?true user_id:long date:int reaction:flags.2?Reaction = StoryView;
```

* ID : `#b0bdeac5`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/storyView/](https://tl.liveproto.dev/constructor/storyView/)
* Telegram docs : [core.telegram.org/constructor/storyView](https://core.telegram.org/constructor/storyView)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `blocked` | `true` | Flag `flags.0` | Whether we have completely blocked this user, including from viewing more of our stories |
| `blocked_my_stories_from` | `true` | Flag `flags.1` | Whether we have blocked this user from viewing more of our stories |
| `user_id` | `long` | Required | The user that viewed the story |
| `date` | `int` | Required | When did the user view the story |
| `reaction` | [`Reaction`](../../type/Reaction/README.md) | Optional `flags.2` | If present, contains the reaction that the user left on the story |

## Type

[`StoryView`](../../type/StoryView/README.md)

Other constructors of this type : [`storyViewPublicForward`](../../constructor/storyViewPublicForward/README.md) , [`storyViewPublicRepost`](../../constructor/storyViewPublicRepost/README.md)

## Related

[`storyViews`](../../constructor/storyViews/README.md) , [`storyViewPublicForward`](../../constructor/storyViewPublicForward/README.md) , [`storyViewPublicRepost`](../../constructor/storyViewPublicRepost/README.md) , [`foundStory`](../../constructor/foundStory/README.md) , [`recentStory`](../../constructor/recentStory/README.md) , [`storyAlbum`](../../constructor/storyAlbum/README.md) , [`storyItem`](../../constructor/storyItem/README.md) , [`storyReaction`](../../constructor/storyReaction/README.md)

## Layer history

* [Layer 161](../../layer/161/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
