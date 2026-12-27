[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / sendStory

# stories.sendStory

Uploads a Telegram Story

```tl
stories.sendStory#8f9e6898 flags:# pinned:flags.2?true noforwards:flags.4?true fwd_modified:flags.7?true peer:InputPeer media:InputMedia media_areas:flags.5?Vector<MediaArea> caption:flags.0?string entities:flags.1?Vector<MessageEntity> privacy_rules:Vector<InputPrivacyRule> random_id:long period:flags.3?int fwd_from_id:flags.6?InputPeer fwd_from_story:flags.6?int albums:flags.8?Vector<int> music:flags.9?InputDocument = Updates;
```

* ID : `#8f9e6898`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.sendStory/](https://tl.liveproto.dev/method/stories.sendStory/)
* Telegram docs : [core.telegram.org/method/stories.sendStory](https://core.telegram.org/method/stories.sendStory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `pinned` | `true` | Flag `flags.2` | Whether to add the story to the profile automatically upon expiration. If not set, the story will only be added to the archive, see here for more info |
| `noforwards` | `true` | Flag `flags.4` | If set, disables forwards, screenshots, and downloads |
| `fwd_modified` | `true` | Flag `flags.7` | Set this flag when reposting stories with fwd\_from\_id+fwd\_from\_story, if the media was modified before reposting |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer to send the story as |
| `media` | [`InputMedia`](../../type/InputMedia/README.md) | Required | The story media |
| `media_areas` | `Vector<`[`MediaArea`](../../type/MediaArea/README.md)`>` | Optional `flags.5` | Media areas associated to the story, see here for more info |
| `caption` | `string` | Optional `flags.0` | Story caption |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.1` | Message entities for styled text, if allowed by the stories\_entities client configuration parameter |
| `privacy_rules` | `Vector<`[`InputPrivacyRule`](../../type/InputPrivacyRule/README.md)`>` | Required | Privacy rules for the story, indicating who can or can't view the story |
| `random_id` | `long` | Required | Unique client message ID required to prevent message resending. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `period` | `int` | Optional `flags.3` | Period after which the story is moved to archive (and to the profile if pinned is set), in seconds; must be one of 6 \* 3600, 12 \* 3600, 86400, or 2 \* 86400 for Telegram Premium users, and 86400 otherwise |
| `fwd_from_id` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.6` | If set, indicates that this story is a repost of story with ID fwd\_from\_story posted by the peer in fwd\_from\_id |
| `fwd_from_story` | `int` | Optional `flags.6` | If set, indicates that this story is a repost of story with ID fwd\_from\_story posted by the peer in fwd\_from\_id |
| `albums` | `Vector<int>` | Optional `flags.8` | If set, adds the story to the specified albums |
| `music` | [`InputDocument`](../../type/InputDocument/README.md) | Optional `flags.9` | If set, the audio track to play as background music for the story |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOOSTS_REQUIRED` | The specified channel must first be boosted by its users in order to perform this action |
| 403 | `BOT_ACCESS_FORBIDDEN` | The specified method can be used over a business connection for some operations, but the specified query attempted an operation that is not allowed over a business connection |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `IMAGE_PROCESS_FAILED` | Failure while processing image |
| 400 | `MEDIA_CAPTION_TOO_LONG` | The caption is too long |
| 400 | `MEDIA_EMPTY` | The provided media object is invalid |
| 400 | `MEDIA_FILE_INVALID` | The specified media file is invalid |
| 400 | `MEDIA_TYPE_INVALID` | The specified media type cannot be used in stories |
| 400 | `MEDIA_VIDEO_STORY_MISSING` | A non-story video cannot be repubblished as a story (emitted when trying to resend a non-story video as a story using [inputDocument](../../constructor/inputDocument/README.md)) |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `PHOTO_INVALID_DIMENSIONS` | The photo dimensions are invalid |
| 400 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |
| 400 | `REACTION_INVALID` | The specified reaction is invalid |
| 400 | `STORIES_TOO_MUCH` | You have hit the maximum active stories limit as specified by the story\_expiring\_limit\_\* client configuration parameters: you should buy a Premium subscription, delete an active story, or wait for the oldest story to expire |
| 400 | `STORY_PERIOD_INVALID` | The specified story period is invalid for this account |
| 400 | `VENUE_ID_INVALID` | The specified venue ID is invalid |
| 400 | `VIDEO_DURATION_INVALID` | The duration of the specified video is invalid |

## Related

[`stories.canSendStory`](../../method/stories.canSendStory/README.md) , [`stories.editStory`](../../method/stories.editStory/README.md) , [`stories.exportStoryLink`](../../method/stories.exportStoryLink/README.md) , [`stories.incrementStoryViews`](../../method/stories.incrementStoryViews/README.md) , [`stories.getStoryReactionsList`](../../method/stories.getStoryReactionsList/README.md) , [`stories.getStoryViewsList`](../../method/stories.getStoryViewsList/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 211](../../layer/211/README.md) : Changed
* [Layer 167](../../layer/167/README.md) : Changed
* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 161](../../layer/161/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
