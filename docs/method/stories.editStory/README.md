[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / editStory

# stories.editStory

Edit an uploaded story

```tl
stories.editStory#2c63a72b flags:# peer:InputPeer id:int media:flags.0?InputMedia media_areas:flags.3?Vector<MediaArea> caption:flags.1?string entities:flags.1?Vector<MessageEntity> privacy_rules:flags.2?Vector<InputPrivacyRule> music:flags.4?InputDocument = Updates;
```

* ID : `#2c63a72b`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.editStory/](https://tl.liveproto.dev/method/stories.editStory/)
* Telegram docs : [core.telegram.org/method/stories.editStory](https://core.telegram.org/method/stories.editStory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the story was posted |
| `id` | `int` | Required | ID of story to edit |
| `media` | [`InputMedia`](../../type/InputMedia/README.md) | Optional `flags.0` | If specified, replaces the story media |
| `media_areas` | `Vector<`[`MediaArea`](../../type/MediaArea/README.md)`>` | Optional `flags.3` | Media areas associated to the story, see here for more info |
| `caption` | `string` | Optional `flags.1` | If specified, replaces the story caption |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.1` | Message entities for styled text in the caption, if allowed by the stories\_entities client configuration parameter |
| `privacy_rules` | `Vector<`[`InputPrivacyRule`](../../type/InputPrivacyRule/README.md)`>` | Optional `flags.2` | If specified, alters the privacy settings of the story, changing who can or can't view the story |
| `music` | [`InputDocument`](../../type/InputDocument/README.md) | Optional `flags.4` | If set, the new audio track to play as background music for the story |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `STORY_NOT_MODIFIED` | The new story information you passed is equal to the previous story information, thus it wasn't modified |

## Related

[`stories.sendStory`](../../method/stories.sendStory/README.md) , [`stories.canSendStory`](../../method/stories.canSendStory/README.md) , [`stories.exportStoryLink`](../../method/stories.exportStoryLink/README.md) , [`stories.incrementStoryViews`](../../method/stories.incrementStoryViews/README.md) , [`stories.getStoryReactionsList`](../../method/stories.getStoryReactionsList/README.md) , [`stories.getStoryViewsList`](../../method/stories.getStoryViewsList/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 161](../../layer/161/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
