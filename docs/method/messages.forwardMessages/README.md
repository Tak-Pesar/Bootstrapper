[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / forwardMessages

# messages.forwardMessages

Forwards messages by their IDs

```tl
messages.forwardMessages#13704a7c flags:# silent:flags.5?true background:flags.6?true with_my_score:flags.8?true drop_author:flags.11?true drop_media_captions:flags.12?true noforwards:flags.14?true allow_paid_floodskip:flags.19?true from_ephemeral:flags.25?true from_peer:InputPeer id:Vector<int> random_id:Vector<long> to_peer:InputPeer top_msg_id:flags.9?int reply_to:flags.22?InputReplyTo schedule_date:flags.10?int schedule_repeat_period:flags.24?int send_as:flags.13?InputPeer quick_reply_shortcut:flags.17?InputQuickReplyShortcut effect:flags.18?long video_timestamp:flags.20?int allow_paid_stars:flags.21?long suggested_post:flags.23?SuggestedPost = Updates;
```

* ID : `#13704a7c`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.forwardMessages/](https://tl.liveproto.dev/method/messages.forwardMessages/)
* Telegram docs : [core.telegram.org/method/messages.forwardMessages](https://core.telegram.org/method/messages.forwardMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `silent` | `true` | Flag `flags.5` | Whether to send messages silently (no notification will be triggered on the destination clients) |
| `background` | `true` | Flag `flags.6` | Whether to send the message in background |
| `with_my_score` | `true` | Flag `flags.8` | When forwarding games, whether to include your score in the game |
| `drop_author` | `true` | Flag `flags.11` | Whether to forward messages without quoting the original author |
| `drop_media_captions` | `true` | Flag `flags.12` | Whether to strip captions from media |
| `noforwards` | `true` | Flag `flags.14` | Only for bots, disallows further re-forwarding and saving of the messages, even if the destination chat doesn't have content protection enabled |
| `allow_paid_floodskip` | `true` | Flag `flags.19` | Bots only: if set, allows sending up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1 Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance |
| `from_ephemeral` | `true` | Flag `flags.25` |  |
| `from_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Source of messages |
| `id` | `Vector<int>` | Required | IDs of messages |
| `random_id` | `Vector<long>` | Required | Random ID to prevent resending of messages. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `to_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Destination peer |
| `top_msg_id` | `int` | Optional `flags.9` | Destination forum topic |
| `reply_to` | [`InputReplyTo`](../../type/InputReplyTo/README.md) | Optional `flags.22` | Can only contain an [inputReplyToMonoForum](../../constructor/inputReplyToMonoForum/README.md), to forward messages to a monoforum topic (mutually exclusive with top\_msg\_id) |
| `schedule_date` | `int` | Optional `flags.10` | Scheduled message date for scheduled messages |
| `schedule_repeat_period` | `int` | Optional `flags.24` | Once sent, this message will be automatically re-scheduled to be re-sent again this many seconds in the future, see here for more info on repeating scheduled messages |
| `send_as` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.13` | Forward the messages as the specified peer |
| `quick_reply_shortcut` | [`InputQuickReplyShortcut`](../../type/InputQuickReplyShortcut/README.md) | Optional `flags.17` | Add the messages to the specified quick reply shortcut , instead |
| `effect` | `long` | Optional `flags.18` | Specifies a message effect to use for the message |
| `video_timestamp` | `int` | Optional `flags.20` | Start playing the video at the specified timestamp (seconds) |
| `allow_paid_stars` | `long` | Optional `flags.21` | For paid messages , specifies the amount of Telegram Stars the user has agreed to pay in order to send the message |
| `suggested_post` | [`SuggestedPost`](../../type/SuggestedPost/README.md) | Optional `flags.23` | Used to suggest a post to a channel, see here for more info on the full flow |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 406 | `ALLOW_PAYMENT_REQUIRED` | This peer only accepts paid messages : this error is only emitted for older layers without paid messages support, so the client must be updated in order to use paid messages. |
| 403 | `ALLOW_PAYMENT_REQUIRED_%d` | This peer charges %d Telegram Stars per message, but the allow\_paid\_stars was not set or its value is smaller than %d |
| 400 | `BROADCAST_PUBLIC_VOTERS_FORBIDDEN` | You can't forward polls with public voters |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 406 | `CHAT_FORWARDS_RESTRICTED` | You can't forward messages from a protected chat |
| 403 | `CHAT_GUEST_SEND_FORBIDDEN` | You join the discussion group before commenting, see here for more info |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `CHAT_RESTRICTED` | You can't send messages in this chat, you were restricted |
| 403 | `CHAT_SEND_AUDIOS_FORBIDDEN` | You can't send audio messages in this chat |
| 403 | `CHAT_SEND_DOCS_FORBIDDEN` | You can't send documents in this chat |
| 403 | `CHAT_SEND_GAME_FORBIDDEN` | You can't send a game to this chat |
| 403 | `CHAT_SEND_GIFS_FORBIDDEN` | You can't send gifs in this chat |
| 403 | `CHAT_SEND_INLINE_FORBIDDEN` | You can't send inline messages in this group |
| 403 | `CHAT_SEND_MEDIA_FORBIDDEN` | You can't send media in this chat |
| 403 | `CHAT_SEND_PHOTOS_FORBIDDEN` | You can't send photos in this chat |
| 403 | `CHAT_SEND_PLAIN_FORBIDDEN` | You can't send non-media (text) messages in this chat |
| 403 | `CHAT_SEND_POLL_FORBIDDEN` | You can't send polls in this chat |
| 403 | `CHAT_SEND_STICKERS_FORBIDDEN` | You can't send stickers in this chat |
| 403 | `CHAT_SEND_VIDEOS_FORBIDDEN` | You can't send videos in this chat |
| 403 | `CHAT_SEND_VOICES_FORBIDDEN` | You can't send voice recordings in this chat |
| 403 | `CHAT_SEND_WEBPAGE_FORBIDDEN` | You can't send webpage previews to this chat |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `GROUPED_MEDIA_INVALID` | Invalid grouped media |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MEDIA_EMPTY` | The provided media object is invalid |
| 400 | `MEDIA_FILE_INVALID` | The specified media file is invalid |
| 400 | `MESSAGE_IDS_EMPTY` | No message ids were provided |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 406 | `PAYMENT_UNSUPPORTED` | A detailed description of the error will be received separately as described here |
| 406 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 403 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |
| 406 | `PRIVACY_PREMIUM_REQUIRED` | You need a Telegram Premium subscription to send a message to this user |
| 400 | `QUICK_REPLIES_BOT_NOT_ALLOWED` | Quick replies cannot be used by bots |
| 400 | `QUICK_REPLIES_TOO_MUCH` | A maximum of appConfig.quick\_replies\_limit shortcuts may be created, the limit was reached |
| 400 | `QUIZ_ANSWER_MISSING` | You can forward a quiz while hiding the original author only after choosing an option in the quiz |
| 500 | `RANDOM_ID_DUPLICATE` | You provided a random ID that was already used |
| 400 | `RANDOM_ID_INVALID` | A provided random ID is invalid |
| 400 | `REPLY_MESSAGES_TOO_MUCH` | Each shortcut can contain a maximum of appConfig.quick\_reply\_messages\_limit messages, the limit was reached |
| 400 | `REPLY_TO_MONOFORUM_PEER_INVALID` | The specified [inputReplyToMonoForum](../../constructor/inputReplyToMonoForum/README.md).monoforum\_peer\_id is invalid |
| 400 | `SCHEDULE_BOT_NOT_ALLOWED` | Bots cannot schedule messages |
| 400 | `SCHEDULE_DATE_TOO_LATE` | You can't schedule a message this far in the future |
| 400 | `SCHEDULE_TOO_MUCH` | There are too many scheduled messages |
| 400 | `SEND_AS_PEER_INVALID` | You can't send messages as the specified peer |
| 400 | `SLOWMODE_MULTI_MSGS_DISABLED` | Slowmode is enabled, you cannot forward multiple messages to this group |
| 420 | `SLOWMODE_WAIT_%d` | Slowmode is enabled in this chat: wait %d seconds before sending another message to this chat |
| 400 | `SUGGESTED_POST_PEER_INVALID` | You cannot send suggested posts to non-monoforum peers |
| 406 | `TOPIC_CLOSED` | This topic was closed, you can't send messages to it anymore |
| 406 | `TOPIC_DELETED` | The specified topic was deleted |
| 400 | `USER_BANNED_IN_CHANNEL` | You're banned from sending messages in supergroups/channels |
| 400 | `USER_BOT_TO_BOT_DISABLED` | Bot-to-bot messaging is disabled because one of the two bots hasn't enabled the Bot to Bot setting in @BotFather |
| 403 | `USER_IS_BLOCKED` | You were blocked by this user |
| 400 | `USER_IS_BOT` | Bots can't send messages to other bots |
| 403 | `VOICE_MESSAGES_FORBIDDEN` | This user's privacy settings forbid you from sending voice messages |
| 400 | `YOU_BLOCKED_USER` | You blocked this user |

## Related

[`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.receivedMessages`](../../method/messages.receivedMessages/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`messages.clickSponsoredMessage`](../../method/messages.clickSponsoredMessage/README.md) , [`messages.deleteScheduledMessages`](../../method/messages.deleteScheduledMessages/README.md) , [`messages.getDiscussionMessage`](../../method/messages.getDiscussionMessage/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Changed
* [Layer 219](../../layer/219/README.md) : Changed
* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 206](../../layer/206/README.md) : Changed
* [Layer 204](../../layer/204/README.md) : Changed
* [Layer 200](../../layer/200/README.md) : Changed
* [Layer 198](../../layer/198/README.md) : Changed
* [Layer 192](../../layer/192/README.md) : Changed
* [Layer 176](../../layer/176/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 136](../../layer/136/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 132](../../layer/132/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Changed
* [Layer 73](../../layer/73/README.md) : Changed
* [Layer 56](../../layer/56/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 48](../../layer/48/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Changed
* [Layer 27](../../layer/27/README.md) : Changed
* [Layer 25](../../layer/25/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
