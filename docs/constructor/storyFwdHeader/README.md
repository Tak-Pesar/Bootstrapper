[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / storyFwdHeader

# storyFwdHeader

Contains info about the original poster of a reposted story

```tl
storyFwdHeader#b826e150 flags:# modified:flags.3?true from:flags.0?Peer from_name:flags.1?string story_id:flags.2?int = StoryFwdHeader;
```

* ID : `#b826e150`
* Schema : API , Layer 233
* Added : [Layer 167](../../layer/167/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/storyFwdHeader/](https://tl.liveproto.dev/constructor/storyFwdHeader/)
* Telegram docs : [core.telegram.org/constructor/storyFwdHeader](https://core.telegram.org/constructor/storyFwdHeader)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `modified` | `true` | Flag `flags.3` | Whether the story media was modified before reposting it (for example by overlaying a round video with a reaction) |
| `from` | [`Peer`](../../type/Peer/README.md) | Optional `flags.0` | Peer that originally posted the story; will be empty for stories forwarded from a user with forwards privacy enabled, in which case from\_name will be set, instead |
| `from_name` | `string` | Optional `flags.1` | Will be set for stories forwarded from a user with forwards privacy enabled, in which case from will also be empty |
| `story_id` | `int` | Optional `flags.2` | , contains the story ID |

## Type

[`StoryFwdHeader`](../../type/StoryFwdHeader/README.md)

## Related

[`messageFwdHeader`](../../constructor/messageFwdHeader/README.md) , [`messageReplyStoryHeader`](../../constructor/messageReplyStoryHeader/README.md) , [`foundStory`](../../constructor/foundStory/README.md) , [`recentStory`](../../constructor/recentStory/README.md) , [`storyAlbum`](../../constructor/storyAlbum/README.md) , [`storyItem`](../../constructor/storyItem/README.md) , [`storyReaction`](../../constructor/storyReaction/README.md) , [`storyView`](../../constructor/storyView/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
