[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / sendInlineBotResult

# messages.sendInlineBotResult

Send a result obtained using [messages.getInlineBotResults](../../method/messages.getInlineBotResults/README.md)

```tl
messages.sendInlineBotResult#c0cf7646 flags:# silent:flags.5?true background:flags.6?true clear_draft:flags.7?true hide_via:flags.11?true peer:InputPeer reply_to:flags.0?InputReplyTo random_id:long query_id:long id:string schedule_date:flags.10?int send_as:flags.13?InputPeer quick_reply_shortcut:flags.17?InputQuickReplyShortcut allow_paid_stars:flags.21?long = Updates;
```

* ID : `#c0cf7646`
* Schema : API , Layer 233
* Added : [Layer 45](../../layer/45/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.sendInlineBotResult/](https://tl.liveproto.dev/method/messages.sendInlineBotResult/)
* Telegram docs : [core.telegram.org/method/messages.sendInlineBotResult](https://core.telegram.org/method/messages.sendInlineBotResult)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `silent` | `true` | Flag `flags.5` | Whether to send the message silently (no notification will be triggered on the other client) |
| `background` | `true` | Flag `flags.6` | Whether to send the message in background |
| `clear_draft` | `true` | Flag `flags.7` | Whether to clear the draft |
| `hide_via` | `true` | Flag `flags.11` | Whether to hide the via @botname in the resulting message (only for bot usernames encountered in the config) |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Destination |
| `reply_to` | [`InputReplyTo`](../../type/InputReplyTo/README.md) | Optional `flags.0` | If set, indicates that the message should be sent in reply to the specified message or story |
| `random_id` | `long` | Required | Random ID to avoid resending the same query. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `query_id` | `long` | Required | Query ID from [messages.getInlineBotResults](../../method/messages.getInlineBotResults/README.md) |
| `id` | `string` | Required | Result ID from [messages.getInlineBotResults](../../method/messages.getInlineBotResults/README.md) |
| `schedule_date` | `int` | Optional `flags.10` | Scheduled message date for scheduled messages |
| `send_as` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.13` | Send this message as the specified peer |
| `quick_reply_shortcut` | [`InputQuickReplyShortcut`](../../type/InputQuickReplyShortcut/README.md) | Optional `flags.17` | Add the message to the specified quick reply shortcut , instead |
| `allow_paid_stars` | `long` | Optional `flags.21` | For paid messages , specifies the amount of Telegram Stars the user has agreed to pay in order to send the message |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `ALLOW_PAYMENT_REQUIRED_%d` | This peer charges %d Telegram Stars per message, but the allow\_paid\_stars was not set or its value is smaller than %d |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 403 | `CHAT_GUEST_SEND_FORBIDDEN` | You join the discussion group before commenting, see here for more info |
| 400 | `CHAT_RESTRICTED` | You can't send messages in this chat, you were restricted |
| 403 | `CHAT_SEND_AUDIOS_FORBIDDEN` | You can't send audio messages in this chat |
| 403 | `CHAT_SEND_GAME_FORBIDDEN` | You can't send a game to this chat |
| 403 | `CHAT_SEND_GIFS_FORBIDDEN` | You can't send gifs in this chat |
| 403 | `CHAT_SEND_INLINE_FORBIDDEN` | You can't send inline messages in this group |
| 403 | `CHAT_SEND_MEDIA_FORBIDDEN` | You can't send media in this chat |
| 403 | `CHAT_SEND_PHOTOS_FORBIDDEN` | You can't send photos in this chat |
| 403 | `CHAT_SEND_PLAIN_FORBIDDEN` | You can't send non-media (text) messages in this chat |
| 403 | `CHAT_SEND_STICKERS_FORBIDDEN` | You can't send stickers in this chat |
| 403 | `CHAT_SEND_VOICES_FORBIDDEN` | You can't send voice recordings in this chat |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `ENTITY_BOUNDS_INVALID` | A specified entity offset or length is invalid, see here for info on how to properly compute the entity offset/length |
| 400 | `INLINE_RESULT_EXPIRED` | The inline query expired |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MEDIA_EMPTY` | The provided media object is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 403 | `PRIVACY_PREMIUM_REQUIRED` | You need a Telegram Premium subscription to send a message to this user |
| 400 | `QUERY_ID_EMPTY` | The query ID is empty |
| 400 | `QUICK_REPLIES_TOO_MUCH` | A maximum of appConfig.quick\_replies\_limit shortcuts may be created, the limit was reached |
| 500 | `RANDOM_ID_DUPLICATE` | You provided a random ID that was already used |
| 400 | `REPLY_MESSAGES_TOO_MUCH` | Each shortcut can contain a maximum of appConfig.quick\_reply\_messages\_limit messages, the limit was reached |
| 400 | `RESULT_ID_EMPTY` | Result ID empty |
| 400 | `RESULT_ID_INVALID` | One of the specified result IDs is invalid |
| 400 | `SCHEDULE_DATE_TOO_LATE` | You can't schedule a message this far in the future |
| 400 | `SCHEDULE_TOO_MUCH` | There are too many scheduled messages |
| 400 | `SEND_AS_PEER_INVALID` | You can't send messages as the specified peer |
| 500 | `SEND_MEDIA_INVALID` | The specified media is invalid |
| 420 | `SLOWMODE_WAIT_%d` | Slowmode is enabled in this chat: wait %d seconds before sending another message to this chat |
| 400 | `TOPIC_DELETED` | The specified topic was deleted |
| 400 | `USER_BANNED_IN_CHANNEL` | You're banned from sending messages in supergroups/channels |
| 400 | `VOICE_MESSAGES_FORBIDDEN` | This user's privacy settings forbid you from sending voice messages |
| 400 | `WEBPAGE_CURL_FAILED` | Failure while fetching the webpage with cURL |
| 400 | `WEBPAGE_MEDIA_EMPTY` | Webpage media empty |
| 400 | `YOU_BLOCKED_USER` | You blocked this user |

## Related

[`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.setInlineBotResults`](../../method/messages.setInlineBotResults/README.md) , [`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.setBotPrecheckoutResults`](../../method/messages.setBotPrecheckoutResults/README.md) , [`messages.setBotShippingResults`](../../method/messages.setBotShippingResults/README.md) , [`messages.setBotGuestChatResult`](../../method/messages.setBotGuestChatResult/README.md) , [`messages.editInlineBotMessageWidgetData`](../../method/messages.editInlineBotMessageWidgetData/README.md) , [`messages.sendBotRequestedPeer`](../../method/messages.sendBotRequestedPeer/README.md)

## Layer history

* [Layer 200](../../layer/200/README.md) : Changed
* [Layer 176](../../layer/176/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Changed
* [Layer 91](../../layer/91/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 48](../../layer/48/README.md) : Changed
* [Layer 45](../../layer/45/README.md) : Added
