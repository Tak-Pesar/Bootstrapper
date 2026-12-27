[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / setCallRating

# phone.setCallRating

Rate a call, returns info about the rating message sent to the official VoIP bot, see here for more info on the full flow

```tl
phone.setCallRating#59ead627 flags:# user_initiative:flags.0?true peer:InputPhoneCall rating:int comment:string = Updates;
```

* ID : `#59ead627`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.setCallRating/](https://tl.liveproto.dev/method/phone.setCallRating/)
* Telegram docs : [core.telegram.org/method/phone.setCallRating](https://core.telegram.org/method/phone.setCallRating)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `user_initiative` | `true` | Flag `flags.0` | Whether the user decided on their own initiative to rate the call, must NOT be set if rating was requested by the server with [phoneCallDiscarded](../../constructor/phoneCallDiscarded/README.md).need\_rating |
| `peer` | [`InputPhoneCall`](../../type/InputPhoneCall/README.md) | Required | The call to rate |
| `rating` | `int` | Required | Rating in 1-5 stars |
| `comment` | `string` | Required | An additional comment with problem hashtags, see here for more info on the full flow |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CALL_PEER_INVALID` | The provided call peer object is invalid |

## Related

[`phone.acceptCall`](../../method/phone.acceptCall/README.md) , [`phone.confirmCall`](../../method/phone.confirmCall/README.md) , [`phone.discardCall`](../../method/phone.discardCall/README.md) , [`phone.receivedCall`](../../method/phone.receivedCall/README.md) , [`phone.requestCall`](../../method/phone.requestCall/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createConferenceCall`](../../method/phone.createConferenceCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md)

## Layer history

* [Layer 96](../../layer/96/README.md) : Changed
* [Layer 65](../../layer/65/README.md) : Added
