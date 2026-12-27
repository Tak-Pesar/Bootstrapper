[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / editPhoto

# channels.editPhoto

Change the photo of a channel/supergroup

```tl
channels.editPhoto#f12e57c9 channel:InputChannel photo:InputChatPhoto = Updates;
```

* ID : `#f12e57c9`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.editPhoto/](https://tl.liveproto.dev/method/channels.editPhoto/)
* Telegram docs : [core.telegram.org/method/channels.editPhoto](https://core.telegram.org/method/channels.editPhoto)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel/supergroup whose photo should be edited |
| `photo` | [`InputChatPhoto`](../../type/InputChatPhoto/README.md) | Required | New photo |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_INVALID` | Invalid chat |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `FILE_PARTS_INVALID` | The number of file parts is invalid |
| 400 | `FILE_REFERENCE_INVALID` | The specified file reference is invalid |
| 400 | `IMAGE_PROCESS_FAILED` | Failure while processing image |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `PHOTO_CROP_SIZE_SMALL` | Photo is too small |
| 400 | `PHOTO_EXT_INVALID` | The extension of the photo is invalid |
| 400 | `PHOTO_FILE_MISSING` | Profile photo file missing |
| 400 | `PHOTO_INVALID` | Photo invalid |
| 400 | `STICKER_MIME_INVALID` | The specified sticker MIME type is invalid |

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
