[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / leaveGroupCallPresentation

# phone.leaveGroupCallPresentation

Stop screen sharing in a non-RTMP video chat/livestream or conference. Presentations are not supported in live stories or RTMP-mode video chats/livestreams, see here for more info

```tl
phone.leaveGroupCallPresentation#1c50d144 call:InputGroupCall = Updates;
```

* ID : `#1c50d144`
* Schema : API , Layer 233
* Added : [Layer 129](../../layer/129/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.leaveGroupCallPresentation/](https://tl.liveproto.dev/method/phone.leaveGroupCallPresentation/)
* Telegram docs : [core.telegram.org/method/phone.leaveGroupCallPresentation](https://core.telegram.org/method/phone.leaveGroupCallPresentation)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Group call whose presentation connection should be stopped |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |

## Related

[`phone.joinGroupCallPresentation`](../../method/phone.joinGroupCallPresentation/README.md) , [`phone.leaveGroupCall`](../../method/phone.leaveGroupCall/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md) , [`phone.deleteGroupCallMessages`](../../method/phone.deleteGroupCallMessages/README.md)

## Layer history

* [Layer 129](../../layer/129/README.md) : Added
