[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / sendMessage

# messages.sendMessage

Sends a message to a chat

```tl
messages.sendMessage#fef48f62 flags:# no_webpage:flags.1?true silent:flags.5?true background:flags.6?true clear_draft:flags.7?true noforwards:flags.14?true update_stickersets_order:flags.15?true invert_media:flags.16?true allow_paid_floodskip:flags.19?true peer:InputPeer reply_to:flags.0?InputReplyTo message:string random_id:long reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> schedule_date:flags.10?int schedule_repeat_period:flags.24?int send_as:flags.13?InputPeer quick_reply_shortcut:flags.17?InputQuickReplyShortcut effect:flags.18?long allow_paid_stars:flags.21?long suggested_post:flags.22?SuggestedPost rich_message:flags.23?InputRichMessage = Updates;
```

* ID : `#fef48f62`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.sendMessage/](https://tl.liveproto.dev/method/messages.sendMessage/)
* Telegram docs : [core.telegram.org/method/messages.sendMessage](https://core.telegram.org/method/messages.sendMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `no_webpage` | `true` | Flag `flags.1` | Set this flag to disable generation of the webpage preview |
| `silent` | `true` | Flag `flags.5` | Send this message silently (no notifications for the receivers) |
| `background` | `true` | Flag `flags.6` | Send this message as background message |
| `clear_draft` | `true` | Flag `flags.7` | Clear the draft field |
| `noforwards` | `true` | Flag `flags.14` | Only for bots, disallows forwarding and saving of the messages, even if the destination chat doesn't have content protection enabled |
| `update_stickersets_order` | `true` | Flag `flags.15` | Whether to move used stickersets to top, see here for more info on this flag |
| `invert_media` | `true` | Flag `flags.16` | If set, any eventual webpage preview will be shown on top of the message instead of at the bottom |
| `allow_paid_floodskip` | `true` | Flag `flags.19` | Bots only: if set, allows sending up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1 Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The destination where the message will be sent |
| `reply_to` | [`InputReplyTo`](../../type/InputReplyTo/README.md) | Optional `flags.0` | If set, indicates that the message should be sent in reply to the specified message or story. Also used to quote other messages |
| `message` | `string` | Required | The message |
| `random_id` | `long` | Required | Unique client message ID required to prevent message resending. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `reply_markup` | [`ReplyMarkup`](../../type/ReplyMarkup/README.md) | Optional `flags.2` | Reply markup for sending bot buttons |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.3` | Message entities for sending styled text |
| `schedule_date` | `int` | Optional `flags.10` | Scheduled message date for scheduled messages |
| `schedule_repeat_period` | `int` | Optional `flags.24` | Once sent, this message will be automatically re-scheduled to be re-sent again this many seconds in the future, see here for more info on repeating scheduled messages |
| `send_as` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.13` | Send this message as the specified peer |
| `quick_reply_shortcut` | [`InputQuickReplyShortcut`](../../type/InputQuickReplyShortcut/README.md) | Optional `flags.17` | Add the message to the specified quick reply shortcut , instead |
| `effect` | `long` | Optional `flags.18` | Specifies a message effect to use for the message |
| `allow_paid_stars` | `long` | Optional `flags.21` | For paid messages , specifies the amount of Telegram Stars the user has agreed to pay in order to send the message |
| `suggested_post` | [`SuggestedPost`](../../type/SuggestedPost/README.md) | Optional `flags.22` | Used to suggest a post to a channel, see here for more info on the full flow |
| `rich_message` | [`InputRichMessage`](../../type/InputRichMessage/README.md) | Optional `flags.23` |  |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `ADMIN_RIGHTS_EMPTY` | The [chatAdminRights](../../constructor/chatAdminRights/README.md) constructor passed in keyboardButtonRequestPeer.peer\_type.user\_admin\_rights has no rights set (i.e. flags is 0) |
| 406 | `ALLOW_PAYMENT_REQUIRED` | This peer only accepts paid messages : this error is only emitted for older layers without paid messages support, so the client must be updated in order to use paid messages. |
| 403 | `ALLOW_PAYMENT_REQUIRED_%d` | This peer charges %d Telegram Stars per message, but the allow\_paid\_stars was not set or its value is smaller than %d |
| 400 | `BALANCE_TOO_LOW` | The transaction cannot be completed because the current Telegram Stars balance is too low |
| 400 | `BOT_DOMAIN_INVALID` | Bot domain invalid |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 400 | `BUSINESS_PEER_INVALID` | Messages can't be set to the specified peer through the current business connection |
| 400 | `BUSINESS_PEER_USAGE_MISSING` | You cannot send a message to a user through a business connection if the user hasn't recently contacted us |
| 400 | `BUTTON_COPY_TEXT_INVALID` | The specified keyboardButtonCopy.copy\_text is invalid |
| 400 | `BUTTON_DATA_INVALID` | The data of one or more of the buttons you provided is invalid |
| 400 | `BUTTON_ID_INVALID` | The specified button ID is invalid |
| 400 | `BUTTON_TYPE_INVALID` | The type of one or more of the buttons you provided is invalid |
| 400 | `BUTTON_URL_INVALID` | Button URL invalid |
| 400 | `BUTTON_USER_INVALID` | The user\_id passed to inputKeyboardButtonUserProfile is invalid! |
| 400 | `BUTTON_USER_PRIVACY_RESTRICTED` | The privacy setting of the user specified in a inputKeyboardButtonUserProfile button do not allow creating such a button |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_MONOFORUM_UNSUPPORTED` | Monoforums do not support this feature |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_FORWARDS_RESTRICTED` | You can't forward messages from a protected chat |
| 403 | `CHAT_GUEST_SEND_FORBIDDEN` | You join the discussion group before commenting, see here for more info |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `CHAT_RESTRICTED` | You can't send messages in this chat, you were restricted |
| 403 | `CHAT_SEND_PLAIN_FORBIDDEN` | You can't send non-media (text) messages in this chat |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `DOCUMENT_INVALID` | The specified document is invalid |
| 400 | `EFFECT_CHAT_INVALID` | Message effects can only be used in private 1-on-1 chats, but the caller tried to send a message with an effect to a group or channel |
| 400 | `ENCRYPTION_DECLINED` | The secret chat was declined |
| 400 | `ENTITIES_TOO_LONG` | You provided too many styled message entities |
| 400 | `ENTITY_BOUNDS_INVALID` | A specified entity offset or length is invalid, see here for info on how to properly compute the entity offset/length |
| 400 | `ENTITY_DATE_FORMAT_INVALID` | One of the passed [messageEntityFormattedDate](../../constructor/messageEntityFormattedDate/README.md) objects has an invalid format (i.e. an invalid combination of the format flags) |
| 400 | `ENTITY_DATE_INVALID` | One of the passed [messageEntityFormattedDate](../../constructor/messageEntityFormattedDate/README.md) objects has an invalid date: the allowed value ranges from 0 to the current date plus 1098 days (time()+1098\*86400) |
| 400 | `ENTITY_DATE_TOO_LONG` | The maximum text span that can be covered by a date entity is 31 UTF-16 code units if any of the date formatting flags is set, or 127 UTF-16 code units without. |
| 400 | `ENTITY_MENTION_USER_INVALID` | You mentioned an invalid user |
| 400 | `FROM_MESSAGE_BOT_DISABLED` | Bots can't use fromMessage min constructors |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MESSAGE_EMPTY` | The provided message is empty |
| 400 | `MESSAGE_TOO_LONG` | The provided message is too long |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 500 | `MSG_WAIT_FAILED` | A waiting call returned an error |
| 406 | `PAYMENT_UNSUPPORTED` | A detailed description of the error will be received separately as described here |
| 404 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `PEER_TYPES_INVALID` | The passed keyboardButtonSwitchInline.peer\_types field is invalid |
| 400 | `PINNED_DIALOGS_TOO_MUCH` | Too many pinned dialogs |
| 400 | `POLL_OPTION_INVALID` | Invalid poll option provided |
| 403 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |
| 406 | `PRIVACY_PREMIUM_REQUIRED` | You need a Telegram Premium subscription to send a message to this user |
| 400 | `QUICK_REPLIES_BOT_NOT_ALLOWED` | Quick replies cannot be used by bots |
| 400 | `QUICK_REPLIES_TOO_MUCH` | A maximum of appConfig.quick\_replies\_limit shortcuts may be created, the limit was reached |
| 400 | `QUOTE_TEXT_INVALID` | The specified reply\_to.quote\_text field is invalid |
| 500 | `RANDOM_ID_DUPLICATE` | You provided a random ID that was already used |
| 400 | `RANDOM_ID_EMPTY` | Random ID empty |
| 400 | `REPLY_MARKUP_INVALID` | The provided reply markup is invalid |
| 400 | `REPLY_MARKUP_TOO_LONG` | The specified reply\_markup is too long |
| 400 | `REPLY_MESSAGES_TOO_MUCH` | Each shortcut can contain a maximum of appConfig.quick\_reply\_messages\_limit messages, the limit was reached |
| 400 | `REPLY_MESSAGE_ID_INVALID` | The specified reply-to message ID is invalid |
| 400 | `REPLY_TO_INVALID` | The specified reply\_to field is invalid |
| 400 | `REPLY_TO_MONOFORUM_PEER_INVALID` | The specified [inputReplyToMonoForum](../../constructor/inputReplyToMonoForum/README.md).monoforum\_peer\_id is invalid |
| 400 | `REPLY_TO_USER_INVALID` | The replied-to user is invalid |
| 400 | `SCHEDULE_BOT_NOT_ALLOWED` | Bots cannot schedule messages |
| 400 | `SCHEDULE_DATE_TOO_LATE` | You can't schedule a message this far in the future |
| 400 | `SCHEDULE_STATUS_PRIVATE` | Can't schedule until user is online, if the user's last seen timestamp is hidden by their privacy settings |
| 400 | `SCHEDULE_TOO_MUCH` | There are too many scheduled messages |
| 400 | `SEND_AS_PEER_INVALID` | You can't send messages as the specified peer |
| 420 | `SLOWMODE_WAIT_%d` | Slowmode is enabled in this chat: wait %d seconds before sending another message to this chat |
| 400 | `STORIES_NEVER_CREATED` | This peer hasn't ever posted any stories |
| 400 | `STORY_ID_INVALID` | The specified story ID is invalid |
| 400 | `SUGGESTED_POST_AMOUNT_INVALID` | The specified price for the suggested post is invalid |
| 400 | `SUGGESTED_POST_PEER_INVALID` | You cannot send suggested posts to non-monoforum peers |
| 406 | `TOPIC_CLOSED` | This topic was closed, you can't send messages to it anymore |
| 406 | `TOPIC_DELETED` | The specified topic was deleted |
| 400 | `USER_BANNED_IN_CHANNEL` | You're banned from sending messages in supergroups/channels |
| 400 | `USER_BOT_TO_BOT_DISABLED` | Bot-to-bot messaging is disabled because one of the two bots hasn't enabled the Bot to Bot setting in @BotFather |
| 403 | `USER_IS_BLOCKED` | You were blocked by this user |
| 400 | `USER_IS_BOT` | Bots can't send messages to other bots |
| 400 | `WC_CONVERT_URL_INVALID` | WC convert URL invalid |
| 400 | `YOU_BLOCKED_USER` | You blocked this user |

## Related

[`messages.sendScheduledMessages`](../../method/messages.sendScheduledMessages/README.md) , [`messages.sendQuickReplyMessages`](../../method/messages.sendQuickReplyMessages/README.md) , [`messages.sendWebViewResultMessage`](../../method/messages.sendWebViewResultMessage/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.receivedMessages`](../../method/messages.receivedMessages/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Changed
* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 206](../../layer/206/README.md) : Changed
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
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 48](../../layer/48/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 36](../../layer/36/README.md) : Changed
* [Layer 34](../../layer/34/README.md) : Changed
* [Layer 31](../../layer/31/README.md) : Changed
* [Layer 27](../../layer/27/README.md) : Changed
* [Layer 25](../../layer/25/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
