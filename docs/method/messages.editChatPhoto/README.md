[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / editChatPhoto

# messages.editChatPhoto

Changes chat photo and sends a service message on it

```tl
messages.editChatPhoto#35ddd674 chat_id:long photo:InputChatPhoto = Updates;
```

* ID : `#35ddd674`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.editChatPhoto/](https://tl.liveproto.dev/method/messages.editChatPhoto/)
* Telegram docs : [core.telegram.org/method/messages.editChatPhoto](https://core.telegram.org/method/messages.editChatPhoto)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chat_id` | `long` | Required | Chat ID |
| `photo` | [`InputChatPhoto`](../../type/InputChatPhoto/README.md) | Required | Photo to be set |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 400 | `IMAGE_PROCESS_FAILED` | Failure while processing image |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `PHOTO_CROP_SIZE_SMALL` | Photo is too small |
| 400 | `PHOTO_EXT_INVALID` | The extension of the photo is invalid |
| 400 | `PHOTO_INVALID` | Photo invalid |

## Related

[`messages.editChatAbout`](../../method/messages.editChatAbout/README.md) , [`messages.editChatAdmin`](../../method/messages.editChatAdmin/README.md) , [`messages.editChatCreator`](../../method/messages.editChatCreator/README.md) , [`messages.editChatTitle`](../../method/messages.editChatTitle/README.md) , [`messages.editChatParticipantRank`](../../method/messages.editChatParticipantRank/README.md) , [`messages.editExportedChatInvite`](../../method/messages.editExportedChatInvite/README.md) , [`messages.editChatDefaultBannedRights`](../../method/messages.editChatDefaultBannedRights/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 27](../../layer/27/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
