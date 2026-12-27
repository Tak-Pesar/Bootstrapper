[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / editMessage

# messages.editMessage

Edit message

```tl
messages.editMessage#b106e66c flags:# no_webpage:flags.1?true invert_media:flags.16?true peer:InputPeer id:int message:flags.11?string media:flags.14?InputMedia reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> schedule_date:flags.15?int schedule_repeat_period:flags.18?int quick_reply_shortcut_id:flags.17?int rich_message:flags.23?InputRichMessage = Updates;
```

* ID : `#b106e66c`
* Schema : API , Layer 233
* Added : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.editMessage/](https://tl.liveproto.dev/method/messages.editMessage/)
* Telegram docs : [core.telegram.org/method/messages.editMessage](https://core.telegram.org/method/messages.editMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `no_webpage` | `true` | Flag `flags.1` | Disable webpage preview |
| `invert_media` | `true` | Flag `flags.16` | If set, any eventual webpage preview will be shown on top of the message instead of at the bottom |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Where was the message sent |
| `id` | `int` | Required | ID of the message to edit |
| `message` | `string` | Optional `flags.11` | New message |
| `media` | [`InputMedia`](../../type/InputMedia/README.md) | Optional `flags.14` | New attached media |
| `reply_markup` | [`ReplyMarkup`](../../type/ReplyMarkup/README.md) | Optional `flags.2` | Reply markup for inline keyboards |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.3` | Message entities for styled text |
| `schedule_date` | `int` | Optional `flags.15` | Scheduled message date for scheduled messages |
| `schedule_repeat_period` | `int` | Optional `flags.18` | Once sent, this message will be automatically re-scheduled to be re-sent again this many seconds in the future, see here for more info on repeating scheduled messages |
| `quick_reply_shortcut_id` | `int` | Optional `flags.17` | If specified, edits a quick reply shortcut message, instead |
| `rich_message` | [`InputRichMessage`](../../type/InputRichMessage/README.md) | Optional `flags.23` |  |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_DOMAIN_INVALID` | Bot domain invalid |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 400 | `BUSINESS_PEER_INVALID` | Messages can't be set to the specified peer through the current business connection |
| 400 | `BUTTON_COPY_TEXT_INVALID` | The specified keyboardButtonCopy.copy\_text is invalid |
| 400 | `BUTTON_DATA_INVALID` | The data of one or more of the buttons you provided is invalid |
| 400 | `BUTTON_TYPE_INVALID` | The type of one or more of the buttons you provided is invalid |
| 400 | `BUTTON_URL_INVALID` | Button URL invalid |
| 400 | `BUTTON_USER_PRIVACY_RESTRICTED` | The privacy setting of the user specified in a inputKeyboardButtonUserProfile button do not allow creating such a button |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_FORWARDS_RESTRICTED` | You can't forward messages from a protected chat |
| 403 | `CHAT_SEND_GIFS_FORBIDDEN` | You can't send gifs in this chat |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `DOCUMENT_INVALID` | The specified document is invalid |
| 406 | `EDIT_MESSAGE_TEMP_RESTRICTED` | Message editing is temporarily forbidden for this user due to regulatory restrictions |
| 400 | `ENTITIES_TOO_LONG` | You provided too many styled message entities |
| 400 | `ENTITY_BOUNDS_INVALID` | A specified entity offset or length is invalid, see here for info on how to properly compute the entity offset/length |
| 400 | `FILE_PARTS_INVALID` | The number of file parts is invalid |
| 400 | `IMAGE_PROCESS_FAILED` | Failure while processing image |
| 403 | `INLINE_BOT_REQUIRED` | Only the inline bot can edit message |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MEDIA_CAPTION_TOO_LONG` | The caption is too long |
| 400 | `MEDIA_EMPTY` | The provided media object is invalid |
| 400 | `MEDIA_GROUPED_INVALID` | You tried to send media of different types in an album |
| 400 | `MEDIA_INVALID` | Media invalid |
| 400 | `MEDIA_NEW_INVALID` | The new media is invalid |
| 400 | `MEDIA_PREV_INVALID` | Previous media invalid |
| 400 | `MEDIA_TTL_INVALID` | The specified media TTL is invalid |
| 403 | `MESSAGE_AUTHOR_REQUIRED` | Message author required |
| 400 | `MESSAGE_EDIT_TIME_EXPIRED` | You can't edit this message anymore, too much time has passed since its creation |
| 400 | `MESSAGE_EMPTY` | The provided message is empty |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `MESSAGE_NOT_MODIFIED` | The provided message data is identical to the previous message data, the message wasn't modified |
| 400 | `MESSAGE_TOO_LONG` | The provided message is too long |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 500 | `MSG_WAIT_FAILED` | A waiting call returned an error |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `PEER_TYPES_INVALID` | The passed keyboardButtonSwitchInline.peer\_types field is invalid |
| 400 | `PHOTO_EXT_INVALID` | The extension of the photo is invalid |
| 400 | `PHOTO_INVALID_DIMENSIONS` | The photo dimensions are invalid |
| 400 | `PHOTO_SAVE_FILE_INVALID` | Internal issues, try again later |
| 400 | `REPLY_MARKUP_INVALID` | The provided reply markup is invalid |
| 400 | `REPLY_MARKUP_TOO_LONG` | The specified reply\_markup is too long |
| 400 | `SCHEDULE_DATE_INVALID` | Invalid schedule date provided |
| 400 | `TODO_ITEMS_EMPTY` | A checklist was specified, but no checklist items were passed |
| 400 | `TODO_ITEM_DUPLICATE` | Duplicate checklist items detected |
| 400 | `USER_BANNED_IN_CHANNEL` | You're banned from sending messages in supergroups/channels |
| 400 | `WEBPAGE_NOT_FOUND` | A preview for the specified webpage url could not be generated |

## Related

[`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.editMessageWidgetData`](../../method/messages.editMessageWidgetData/README.md) , [`messages.getMessageEditData`](../../method/messages.getMessageEditData/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.editInlineBotMessageWidgetData`](../../method/messages.editInlineBotMessageWidgetData/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.receivedMessages`](../../method/messages.receivedMessages/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Changed
* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 176](../../layer/176/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Changed
* [Layer 91](../../layer/91/README.md) : Changed
* [Layer 79](../../layer/79/README.md) : Changed
* [Layer 72](../../layer/72/README.md) : Changed
* [Layer 51](../../layer/51/README.md) : Added
