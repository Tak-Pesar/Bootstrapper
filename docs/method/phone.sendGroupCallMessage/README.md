[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / sendGroupCallMessage

# phone.sendGroupCallMessage

Send an in-call message to all participants of a video chat/livestream or live story, including in RTMP mode, see here for more info

```tl
phone.sendGroupCallMessage#b1d11410 flags:# call:InputGroupCall random_id:long message:TextWithEntities allow_paid_stars:flags.0?long send_as:flags.1?InputPeer = Updates;
```

* ID : `#b1d11410`
* Schema : API , Layer 233
* Added : [Layer 216](../../layer/216/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.sendGroupCallMessage/](https://tl.liveproto.dev/method/phone.sendGroupCallMessage/)
* Telegram docs : [core.telegram.org/method/phone.sendGroupCallMessage](https://core.telegram.org/method/phone.sendGroupCallMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Video chat/livestream or live story that should receive the message, reaction or donation |
| `random_id` | `long` | Required | Fresh client-generated random ID used to deduplicate the message or donation. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `message` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | Message text or emoji reaction; pass an empty value when sending a standalone paid live story donation |
| `allow_paid_stars` | `long` | Optional `flags.0` | User-confirmed number of Telegram Stars to donate with a live story comment or standalone donation |
| `send_as` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.1` | Optional peer to display as the author of a live story message or reaction; can only be used for live stories |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |
| 400 | `GROUPCALL_JOIN_MISSING` | You haven't joined this group call |

## Related

[`phone.sendGroupCallEncryptedMessage`](../../method/phone.sendGroupCallEncryptedMessage/README.md) , [`phone.deleteGroupCallMessages`](../../method/phone.deleteGroupCallMessages/README.md) , [`phone.deleteGroupCallParticipantMessages`](../../method/phone.deleteGroupCallParticipantMessages/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 216](../../layer/216/README.md) : Added
