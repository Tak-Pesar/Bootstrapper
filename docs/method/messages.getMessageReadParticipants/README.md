[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getMessageReadParticipants

# messages.getMessageReadParticipants

Get which users read a specific message: only available for groups and supergroups with less than chat\_read\_mark\_size\_threshold members, read receipts will be stored for chat\_read\_mark\_expire\_period seconds after the message was sent, see client configuration for more info

```tl
messages.getMessageReadParticipants#31c1c44f peer:InputPeer msg_id:int = Vector<ReadParticipantDate>;
```

* ID : `#31c1c44f`
* Schema : API , Layer 233
* Added : [Layer 133](../../layer/133/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getMessageReadParticipants/](https://tl.liveproto.dev/method/messages.getMessageReadParticipants/)
* Telegram docs : [core.telegram.org/method/messages.getMessageReadParticipants](https://core.telegram.org/method/messages.getMessageReadParticipants)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Dialog |
| `msg_id` | `int` | Required | Message ID |

## Result

`Vector<`[`ReadParticipantDate`](../../type/ReadParticipantDate/README.md)`>`

Constructors that can be returned : [`readParticipantDate`](../../constructor/readParticipantDate/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_TOO_BIG` | This method is not available for groups with more than chat\_read\_mark\_size\_threshold members, see client configuration |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `MSG_TOO_OLD` | chat\_read\_mark\_expire\_period seconds have passed since the message was sent, read receipts were deleted |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.getDiscussionMessage`](../../method/messages.getDiscussionMessage/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getMessagesViews`](../../method/messages.getMessagesViews/README.md) , [`messages.getRichMessage`](../../method/messages.getRichMessage/README.md) , [`messages.getScheduledMessages`](../../method/messages.getScheduledMessages/README.md) , [`messages.getSponsoredMessages`](../../method/messages.getSponsoredMessages/README.md) , [`messages.readMessageContents`](../../method/messages.readMessageContents/README.md)

## Layer history

* [Layer 154](../../layer/154/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Added
