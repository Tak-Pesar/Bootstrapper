[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StoryItem

# StoryItem

Represents a Telegram Story

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StoryItem/](https://tl.liveproto.dev/type/StoryItem/)
* Telegram docs : [core.telegram.org/type/StoryItem](https://core.telegram.org/type/StoryItem)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`storyItemDeleted`](../../constructor/storyItemDeleted/README.md) | `#51e6ee4f` | Represents a previously active story, that was deleted |
| [`storyItemSkipped`](../../constructor/storyItemSkipped/README.md) | `#ffadc913` | Represents an active story, whose full information was omitted for space and performance reasons; use stories.getStoriesByID to fetch full info about… |
| [`storyItem`](../../constructor/storyItem/README.md) | `#16a4b93c` | Represents a story |

## Signature

```tl
storyItemDeleted#51e6ee4f id:int = StoryItem;
storyItemSkipped#ffadc913 flags:# close_friends:flags.8?true live:flags.9?true id:int date:int expire_date:int = StoryItem;
storyItem#16a4b93c flags:# pinned:flags.5?true public:flags.7?true close_friends:flags.8?true min:flags.9?true noforwards:flags.10?true edited:flags.11?true contacts:flags.12?true selected_contacts:flags.13?true out:flags.16?true id:int date:int from_id:flags.18?Peer fwd_from:flags.17?StoryFwdHeader expire_date:int caption:flags.0?string entities:flags.1?Vector<MessageEntity> media:MessageMedia media_areas:flags.14?Vector<MediaArea> privacy:flags.2?Vector<PrivacyRule> views:flags.3?StoryViews sent_reaction:flags.15?Reaction albums:flags.19?Vector<int> music:flags.20?Document = StoryItem;
```

## Used by

### Contained in 9

[`foundStory`](../../constructor/foundStory/README.md) , [`messageMediaStory`](../../constructor/messageMediaStory/README.md) , [`peerStories`](../../constructor/peerStories/README.md) , [`publicForwardStory`](../../constructor/publicForwardStory/README.md) , [`stories.stories`](../../constructor/stories.stories/README.md) , [`storyReactionPublicRepost`](../../constructor/storyReactionPublicRepost/README.md) , [`storyViewPublicRepost`](../../constructor/storyViewPublicRepost/README.md) , [`updateStory`](../../constructor/updateStory/README.md) , [`webPageAttributeStory`](../../constructor/webPageAttributeStory/README.md)

## Layer history

* [Layer 160](../../layer/160/README.md) : Added
