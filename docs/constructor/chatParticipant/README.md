[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chatParticipant

# chatParticipant

Basic group member (not usable by supergroups)

```tl
chatParticipant#38e79fde flags:# user_id:long inviter_id:long date:int rank:flags.0?string = ChatParticipant;
```

* ID : `#38e79fde`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatParticipant/](https://tl.liveproto.dev/constructor/chatParticipant/)
* Telegram docs : [core.telegram.org/constructor/chatParticipant](https://core.telegram.org/constructor/chatParticipant)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `user_id` | `long` | Required | Member user ID |
| `inviter_id` | `long` | Required | ID of the user that added the member to the group |
| `date` | `int` | Required | Date added to the group |
| `rank` | `string` | Optional `flags.0` | The participant's tag |

## Type

[`ChatParticipant`](../../type/ChatParticipant/README.md)

Other constructors of this type : [`chatParticipantCreator`](../../constructor/chatParticipantCreator/README.md) , [`chatParticipantAdmin`](../../constructor/chatParticipantAdmin/README.md)

## Related

[`chatParticipants`](../../constructor/chatParticipants/README.md) , [`chatParticipantAdmin`](../../constructor/chatParticipantAdmin/README.md) , [`chatParticipantCreator`](../../constructor/chatParticipantCreator/README.md) , [`chatParticipantsForbidden`](../../constructor/chatParticipantsForbidden/README.md) , [`updateChatParticipant`](../../constructor/updateChatParticipant/README.md) , [`updateChatParticipants`](../../constructor/updateChatParticipants/README.md) , [`updateChatParticipantAdd`](../../constructor/updateChatParticipantAdd/README.md) , [`updateChatParticipantAdmin`](../../constructor/updateChatParticipantAdmin/README.md)

## Layer history

* [Layer 223](../../layer/223/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
