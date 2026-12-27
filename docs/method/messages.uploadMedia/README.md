[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / uploadMedia

# messages.uploadMedia

Upload a file and associate it to a chat (without actually sending it to the chat)

```tl
messages.uploadMedia#14967978 flags:# business_connection_id:flags.0?string peer:InputPeer media:InputMedia = MessageMedia;
```

* ID : `#14967978`
* Schema : API , Layer 233
* Added : [Layer 67](../../layer/67/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.uploadMedia/](https://tl.liveproto.dev/method/messages.uploadMedia/)
* Telegram docs : [core.telegram.org/method/messages.uploadMedia](https://core.telegram.org/method/messages.uploadMedia)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `business_connection_id` | `string` | Optional `flags.0` | Whether the media will be used only in the specified business connection , and not directly by the bot |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The chat, can be [inputPeerEmpty](../../constructor/inputPeerEmpty/README.md) for bots and [inputPeerSelf](../../constructor/inputPeerSelf/README.md) for users |
| `media` | [`InputMedia`](../../type/InputMedia/README.md) | Required | File uploaded in chunks as described in files |

## Result

[`MessageMedia`](../../type/MessageMedia/README.md)

Constructors that can be returned : [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaPhoto`](../../constructor/messageMediaPhoto/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaUnsupported`](../../constructor/messageMediaUnsupported/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`messageMediaVenue`](../../constructor/messageMediaVenue/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md) , [`messageMediaInvoice`](../../constructor/messageMediaInvoice/README.md) , [`messageMediaGeoLive`](../../constructor/messageMediaGeoLive/README.md) , [`messageMediaPoll`](../../constructor/messageMediaPoll/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaStory`](../../constructor/messageMediaStory/README.md) , [`messageMediaGiveaway`](../../constructor/messageMediaGiveaway/README.md) , [`messageMediaGiveawayResults`](../../constructor/messageMediaGiveawayResults/README.md) , [`messageMediaPaidMedia`](../../constructor/messageMediaPaidMedia/README.md) , [`messageMediaToDo`](../../constructor/messageMediaToDo/README.md) , [`messageMediaVideoStream`](../../constructor/messageMediaVideoStream/README.md) , [`messageMediaWidget`](../../constructor/messageMediaWidget/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `CHAT_RESTRICTED` | You can't send messages in this chat, you were restricted |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `FILE_PARTS_INVALID` | The number of file parts is invalid |
| 400 | `FILE_PART_LENGTH_INVALID` | The length of a file part is invalid |
| 400 | `IMAGE_PROCESS_FAILED` | Failure while processing image |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MEDIA_INVALID` | Media invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `PHOTO_EXT_INVALID` | The extension of the photo is invalid |
| 400 | `PHOTO_INVALID_DIMENSIONS` | The photo dimensions are invalid |
| 400 | `PHOTO_SAVE_FILE_INVALID` | Internal issues, try again later |
| 400 | `USER_BANNED_IN_CHANNEL` | You're banned from sending messages in supergroups/channels |
| 400 | `VOICE_MESSAGES_FORBIDDEN` | This user's privacy settings forbid you from sending voice messages |
| 400 | `WEBPAGE_CURL_FAILED` | Failure while fetching the webpage with cURL |

## Related

[`messages.uploadImportedMedia`](../../method/messages.uploadImportedMedia/README.md) , [`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.getExtendedMedia`](../../method/messages.getExtendedMedia/README.md) , [`messages.searchSentMedia`](../../method/messages.searchSentMedia/README.md) , [`messages.sendMultiMedia`](../../method/messages.sendMultiMedia/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Changed
* [Layer 67](../../layer/67/README.md) : Added
* [Layer 64](../../layer/64/README.md) : Added
