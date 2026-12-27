[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / editForumTopic

# messages.editForumTopic

Edit forum topic

```tl
messages.editForumTopic#cecc1134 flags:# peer:InputPeer topic_id:int title:flags.0?string icon_emoji_id:flags.1?long closed:flags.2?Bool hidden:flags.3?Bool = Updates;
```

* ID : `#cecc1134`
* Schema : API , Layer 233
* Added : [Layer 216](../../layer/216/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.editForumTopic/](https://tl.liveproto.dev/method/messages.editForumTopic/)
* Telegram docs : [core.telegram.org/method/messages.editForumTopic](https://core.telegram.org/method/messages.editForumTopic)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The supergroup forum, private chat (for forum-enabled bots) or bot forum (for users) where the topic is located |
| `topic_id` | `int` | Required | Topic ID |
| `title` | `string` | Optional `flags.0` | If present, will update the topic title (maximum UTF-8 length: 128) |
| `icon_emoji_id` | `long` | Optional `flags.1` | If present, updates the custom emoji used as topic icon. Telegram Premium users can use any custom emoji, other users can only use the custom emojis contained in the [inputStickerSetEmojiDefaultTopicIcons](../../constructor/inputStickerSetEmojiDefaultTopicIcons/README.md) emoji pack. Pass 0 to switch to the fallback topic icon |
| `closed` | [`Bool`](../../type/Bool/README.md) | Optional `flags.2` | If present, will update the open/closed status of the topic |
| `hidden` | [`Bool`](../../type/Bool/README.md) | Optional `flags.3` | If present, will hide/unhide the topic (only valid for the "General" topic, id=1) |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `TOPIC_CLOSE_SEPARATELY` | The close flag cannot be provided together with any of the other flags |
| 400 | `TOPIC_NOT_MODIFIED` | The updated topic info is equal to the current topic info, nothing was changed |

## Related

[`messages.createForumTopic`](../../method/messages.createForumTopic/README.md) , [`messages.getForumTopics`](../../method/messages.getForumTopics/README.md) , [`messages.reorderPinnedForumTopics`](../../method/messages.reorderPinnedForumTopics/README.md) , [`messages.updatePinnedForumTopic`](../../method/messages.updatePinnedForumTopic/README.md) , [`messages.getForumTopicsByID`](../../method/messages.getForumTopicsByID/README.md) , [`messages.deleteTopicHistory`](../../method/messages.deleteTopicHistory/README.md)

## Layer history

* [Layer 216](../../layer/216/README.md) : Added
