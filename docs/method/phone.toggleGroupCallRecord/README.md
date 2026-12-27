[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / toggleGroupCallRecord

# phone.toggleGroupCallRecord

Start or stop recording a video chat/livestream, see here for more info. The recorded audio and video streams will be automatically sent to Saved Messages (the chat with ourselves)

```tl
phone.toggleGroupCallRecord#f128c708 flags:# start:flags.0?true video:flags.2?true call:InputGroupCall title:flags.1?string video_portrait:flags.2?Bool = Updates;
```

* ID : `#f128c708`
* Schema : API , Layer 233
* Added : [Layer 125](../../layer/125/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.toggleGroupCallRecord/](https://tl.liveproto.dev/method/phone.toggleGroupCallRecord/)
* Telegram docs : [core.telegram.org/method/phone.toggleGroupCallRecord](https://core.telegram.org/method/phone.toggleGroupCallRecord)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `start` | `true` | Flag `flags.0` | Whether to start or stop recording |
| `video` | `true` | Flag `flags.2` | Whether to also record video streams |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Video chat/livestream to record |
| `title` | `string` | Optional `flags.1` | Recording title |
| `video_portrait` | [`Bool`](../../type/Bool/README.md) | Optional `flags.2` | If video stream recording is enabled, whether to record in portrait or landscape mode |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `GROUPCALL_FORBIDDEN` | The specified group call cannot be used in this context |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |
| 400 | `GROUPCALL_NOT_MODIFIED` | Group call settings weren't modified |

## Related

[`phone.toggleGroupCallSettings`](../../method/phone.toggleGroupCallSettings/README.md) , [`phone.toggleGroupCallStartSubscription`](../../method/phone.toggleGroupCallStartSubscription/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md) , [`phone.leaveGroupCall`](../../method/phone.leaveGroupCall/README.md)

## Layer history

* [Layer 132](../../layer/132/README.md) : Changed
* [Layer 125](../../layer/125/README.md) : Added
