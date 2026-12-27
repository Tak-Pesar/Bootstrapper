[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / editGroupCallParticipant

# phone.editGroupCallParticipant

Edit information about a participant of a non-RTMP video chat/livestream or conference. The raise\_hand field is only supported in video chats/livestreams, see here for more info

```tl
phone.editGroupCallParticipant#a5273abf flags:# call:InputGroupCall participant:InputPeer muted:flags.0?Bool volume:flags.1?int raise_hand:flags.2?Bool video_stopped:flags.3?Bool video_paused:flags.4?Bool presentation_paused:flags.5?Bool = Updates;
```

* ID : `#a5273abf`
* Schema : API , Layer 233
* Added : [Layer 125](../../layer/125/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.editGroupCallParticipant/](https://tl.liveproto.dev/method/phone.editGroupCallParticipant/)
* Telegram docs : [core.telegram.org/method/phone.editGroupCallParticipant](https://core.telegram.org/method/phone.editGroupCallParticipant)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Non-RTMP video chat/livestream or conference |
| `participant` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The group call participant (can also be the user itself) |
| `muted` | [`Bool`](../../type/Bool/README.md) | Optional `flags.0` | Change the participant's mute state; allowing a forcibly muted participant to self-unmute does not immediately unmute them |
| `volume` | `int` | Optional `flags.1` | New volume, between 1 and 20000; 10000 represents 100%. Without moderation rights, changing another participant's volume affects only local playback |
| `raise_hand` | [`Bool`](../../type/Bool/README.md) | Optional `flags.2` | Raise or lower hand; only supported in video chats/livestreams |
| `video_stopped` | [`Bool`](../../type/Bool/README.md) | Optional `flags.3` | Start or stop the current user's video stream |
| `video_paused` | [`Bool`](../../type/Bool/README.md) | Optional `flags.4` | Pause or resume the current user's video stream |
| `presentation_paused` | [`Bool`](../../type/Bool/README.md) | Optional `flags.5` | Pause or resume the current user's presentation stream |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `GROUPCALL_FORBIDDEN` | The specified group call cannot be used in this context |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |
| 400 | `PARTICIPANT_JOIN_MISSING` | Trying to enable a presentation, when the user hasn't joined the Video Chat with [phone.joinGroupCall](../../method/phone.joinGroupCall/README.md) |
| 400 | `RAISE_HAND_FORBIDDEN` | You cannot raise your hand |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |
| 400 | `USER_VOLUME_INVALID` | The specified user volume is invalid |
| 400 | `VIDEO_PAUSE_FORBIDDEN` | You cannot pause the video stream |
| 400 | `VIDEO_STOP_FORBIDDEN` | You cannot stop the video stream |

## Related

[`phone.deleteGroupCallParticipantMessages`](../../method/phone.deleteGroupCallParticipantMessages/README.md) , [`phone.editGroupCallTitle`](../../method/phone.editGroupCallTitle/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.getGroupParticipants`](../../method/phone.getGroupParticipants/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md)

## Layer history

* [Layer 129](../../layer/129/README.md) : Changed
* [Layer 128](../../layer/128/README.md) : Changed
* [Layer 125](../../layer/125/README.md) : Added
