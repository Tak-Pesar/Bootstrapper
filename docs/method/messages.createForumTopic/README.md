[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / createForumTopic

# messages.createForumTopic

Create a forum topic

```tl
messages.createForumTopic#2f98c3d5 flags:# title_missing:flags.4?true peer:InputPeer title:string icon_color:flags.0?int icon_emoji_id:flags.3?long random_id:long send_as:flags.2?InputPeer = Updates;
```

* ID : `#2f98c3d5`
* Schema : API , Layer 233
* Added : [Layer 216](../../layer/216/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.createForumTopic/](https://tl.liveproto.dev/method/messages.createForumTopic/)
* Telegram docs : [core.telegram.org/method/messages.createForumTopic](https://core.telegram.org/method/messages.createForumTopic)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `title_missing` | `true` | Flag `flags.4` | If set, the topic has no user-defined title, can only be set for the per-user topics of bot forums; if this field is set, the topic title likely needs to be changed by the bot |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The supergroup, private chat (for forum-enabled bots) or forum bot (for users) where to create the topic |
| `title` | `string` | Required | Topic title (maximum UTF-8 length: 128) |
| `icon_color` | `int` | Optional `flags.0` | If no custom emoji icon is specified, specifies the color of the fallback topic icon (RGB), one of 0x6FB9F0, 0xFFD67E, 0xCB86DB, 0x8EEE98, 0xFF93B2, or 0xFB6F5F |
| `icon_emoji_id` | `long` | Optional `flags.3` | ID of the custom emoji used as topic icon. Telegram Premium users can use any custom emoji, other users can only use the custom emojis contained in the [inputStickerSetEmojiDefaultTopicIcons](../../constructor/inputStickerSetEmojiDefaultTopicIcons/README.md) emoji pack |
| `random_id` | `long` | Required | Unique client message ID to prevent duplicate sending of the same event. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `send_as` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.2` | Create the topic as the specified peer |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `BOT_FORUM_CREATE_FORBIDDEN` | Since the bot's user.bot\_forum\_can\_manage\_topics flag is not set, the user cannot create or modify bot forum topics |
| 400 | `CHANNEL_FORUM_MISSING` | This supergroup is not a forum |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 403 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |

## Related

[`messages.editForumTopic`](../../method/messages.editForumTopic/README.md) , [`messages.getForumTopics`](../../method/messages.getForumTopics/README.md) , [`messages.reorderPinnedForumTopics`](../../method/messages.reorderPinnedForumTopics/README.md) , [`messages.updatePinnedForumTopic`](../../method/messages.updatePinnedForumTopic/README.md) , [`messages.getForumTopicsByID`](../../method/messages.getForumTopicsByID/README.md) , [`messages.deleteTopicHistory`](../../method/messages.deleteTopicHistory/README.md)

## Layer history

* [Layer 216](../../layer/216/README.md) : Added
