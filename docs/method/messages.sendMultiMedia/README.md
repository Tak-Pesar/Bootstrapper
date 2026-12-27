[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / sendMultiMedia

# messages.sendMultiMedia

Send an album or grouped media

```tl
messages.sendMultiMedia#1bf89d74 flags:# silent:flags.5?true background:flags.6?true clear_draft:flags.7?true noforwards:flags.14?true update_stickersets_order:flags.15?true invert_media:flags.16?true allow_paid_floodskip:flags.19?true peer:InputPeer reply_to:flags.0?InputReplyTo multi_media:Vector<InputSingleMedia> schedule_date:flags.10?int send_as:flags.13?InputPeer quick_reply_shortcut:flags.17?InputQuickReplyShortcut effect:flags.18?long allow_paid_stars:flags.21?long = Updates;
```

* ID : `#1bf89d74`
* Schema : API , Layer 233
* Added : [Layer 73](../../layer/73/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.sendMultiMedia/](https://tl.liveproto.dev/method/messages.sendMultiMedia/)
* Telegram docs : [core.telegram.org/method/messages.sendMultiMedia](https://core.telegram.org/method/messages.sendMultiMedia)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `silent` | `true` | Flag `flags.5` | Whether to send the album silently (no notification triggered) |
| `background` | `true` | Flag `flags.6` | Send in background? |
| `clear_draft` | `true` | Flag `flags.7` | Whether to clear drafts |
| `noforwards` | `true` | Flag `flags.14` | Only for bots, disallows forwarding and saving of the messages, even if the destination chat doesn't have content protection enabled |
| `update_stickersets_order` | `true` | Flag `flags.15` | Whether to move used stickersets to top, see here for more info on this flag |
| `invert_media` | `true` | Flag `flags.16` | If set, any eventual webpage preview will be shown on top of the message instead of at the bottom |
| `allow_paid_floodskip` | `true` | Flag `flags.19` | Bots only: if set, allows sending up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1 Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The destination chat |
| `reply_to` | [`InputReplyTo`](../../type/InputReplyTo/README.md) | Optional `flags.0` | If set, indicates that the message should be sent in reply to the specified message or story |
| `multi_media` | `Vector<`[`InputSingleMedia`](../../type/InputSingleMedia/README.md)`>` | Required | The medias to send: note that they must be separately uploaded using [messages.uploadMedia](../../method/messages.uploadMedia/README.md) first, using raw inputMediaUploaded\* constructors is not supported |
| `schedule_date` | `int` | Optional `flags.10` | Scheduled message date for scheduled messages |
| `send_as` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.13` | Send this message as the specified peer |
| `quick_reply_shortcut` | [`InputQuickReplyShortcut`](../../type/InputQuickReplyShortcut/README.md) | Optional `flags.17` | Add the message to the specified quick reply shortcut , instead |
| `effect` | `long` | Optional `flags.18` | Specifies a message effect to use for the message |
| `allow_paid_stars` | `long` | Optional `flags.21` | For paid messages , specifies the amount of Telegram Stars the user has agreed to pay in order to send the message |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `ALLOW_PAYMENT_REQUIRED_%d` | This peer charges %d Telegram Stars per message, but the allow\_paid\_stars was not set or its value is smaller than %d |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 400 | `BUSINESS_PEER_INVALID` | Messages can't be set to the specified peer through the current business connection |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_FORWARDS_RESTRICTED` | You can't forward messages from a protected chat |
| 403 | `CHAT_SEND_MEDIA_FORBIDDEN` | You can't send media in this chat |
| 403 | `CHAT_SEND_PHOTOS_FORBIDDEN` | You can't send photos in this chat |
| 403 | `CHAT_SEND_VIDEOS_FORBIDDEN` | You can't send videos in this chat |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `EFFECT_ID_INVALID` | The specified effect ID is invalid |
| 400 | `ENTITY_BOUNDS_INVALID` | A specified entity offset or length is invalid, see here for info on how to properly compute the entity offset/length |
| 400 | `FILE_REFERENCE_%d_EMPTY` | The file reference of the media file at offset %d in the multi\_media array is invalid |
| 400 | `FILE_REFERENCE_%d_EXPIRED` | The file reference of the media file at index %d in the passed media array expired, it must be refreshed as specified in the documentation. |
| 400 | `FILE_REFERENCE_%d_INVALID` | The file reference of the media file at index %d in the passed media array is invalid |
| 400 | `MEDIA_CAPTION_TOO_LONG` | The caption is too long |
| 400 | `MEDIA_EMPTY` | The provided media object is invalid |
| 400 | `MEDIA_INVALID` | Media invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `MULTI_MEDIA_TOO_LONG` | Too many media files for album |
| 406 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 403 | `PRIVACY_PREMIUM_REQUIRED` | You need a Telegram Premium subscription to send a message to this user |
| 400 | `QUICK_REPLIES_BOT_NOT_ALLOWED` | Quick replies cannot be used by bots |
| 400 | `QUICK_REPLIES_TOO_MUCH` | A maximum of appConfig.quick\_replies\_limit shortcuts may be created, the limit was reached |
| 500 | `RANDOM_ID_DUPLICATE` | You provided a random ID that was already used |
| 400 | `RANDOM_ID_EMPTY` | Random ID empty |
| 400 | `REPLY_MESSAGES_TOO_MUCH` | Each shortcut can contain a maximum of appConfig.quick\_reply\_messages\_limit messages, the limit was reached |
| 400 | `REPLY_TO_INVALID` | The specified reply\_to field is invalid |
| 400 | `SCHEDULE_DATE_TOO_LATE` | You can't schedule a message this far in the future |
| 400 | `SCHEDULE_TOO_MUCH` | There are too many scheduled messages |
| 400 | `SEND_AS_PEER_INVALID` | You can't send messages as the specified peer |
| 420 | `SLOWMODE_WAIT_%d` | Slowmode is enabled in this chat: wait %d seconds before sending another message to this chat |
| 400 | `TOPIC_CLOSED` | This topic was closed, you can't send messages to it anymore |
| 400 | `TOPIC_DELETED` | The specified topic was deleted |
| 400 | `USER_BANNED_IN_CHANNEL` | You're banned from sending messages in supergroups/channels |
| 400 | `USER_IS_BLOCKED` | You were blocked by this user |

## Related

[`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.uploadMedia`](../../method/messages.uploadMedia/README.md) , [`messages.getExtendedMedia`](../../method/messages.getExtendedMedia/README.md) , [`messages.searchSentMedia`](../../method/messages.searchSentMedia/README.md) , [`messages.uploadImportedMedia`](../../method/messages.uploadImportedMedia/README.md)

## Layer history

* [Layer 200](../../layer/200/README.md) : Changed
* [Layer 192](../../layer/192/README.md) : Changed
* [Layer 180](../../layer/180/README.md) : Changed
* [Layer 176](../../layer/176/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 136](../../layer/136/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Changed
* [Layer 73](../../layer/73/README.md) : Added
