[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / createGroupCall

# phone.createGroupCall

Create a video chat or livestream, see here for the full flow

```tl
phone.createGroupCall#48cdc6d8 flags:# rtmp_stream:flags.2?true peer:InputPeer random_id:int title:flags.0?string schedule_date:flags.1?int = Updates;
```

* ID : `#48cdc6d8`
* Schema : API , Layer 233
* Added : [Layer 122](../../layer/122/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.createGroupCall/](https://tl.liveproto.dev/method/phone.createGroupCall/)
* Telegram docs : [core.telegram.org/method/phone.createGroupCall](https://core.telegram.org/method/phone.createGroupCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `rtmp_stream` | `true` | Flag `flags.2` | Create the call in RTMP livestream mode , where one external streamer publishes all audio and video |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Associate the group call or livestream to the provided group/supergroup/channel |
| `random_id` | `int` | Required | Unique client message ID required to prevent creation of duplicate group calls. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `title` | `string` | Optional `flags.0` | Call title, if not set defaults to the group/channel's name |
| `schedule_date` | `int` | Optional `flags.1` | Schedule date, at least 10 seconds and at most 8 days in the future; the call must still be manually started using [phone.startScheduledGroupCall](../../method/phone.startScheduledGroupCall/README.md) |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CREATE_CALL_FAILED` | An error occurred while creating the call |
| 400 | `GROUPCALL_ALREADY_DISCARDED` | The group call was already discarded |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `SCHEDULE_DATE_INVALID` | Invalid schedule date provided |

## Related

[`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md) , [`phone.leaveGroupCall`](../../method/phone.leaveGroupCall/README.md) , [`phone.deleteGroupCallMessages`](../../method/phone.deleteGroupCallMessages/README.md) , [`phone.editGroupCallParticipant`](../../method/phone.editGroupCallParticipant/README.md) , [`phone.editGroupCallTitle`](../../method/phone.editGroupCallTitle/README.md)

## Layer history

* [Layer 139](../../layer/139/README.md) : Changed
* [Layer 127](../../layer/127/README.md) : Changed
* [Layer 122](../../layer/122/README.md) : Added
