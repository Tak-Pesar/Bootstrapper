[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chatParticipantCreator

# chatParticipantCreator

Represents the creator of the basic group

```tl
chatParticipantCreator#e1f867b8 flags:# user_id:long rank:flags.0?string = ChatParticipant;
```

* ID : `#e1f867b8`
* Schema : API , Layer 233
* Added : [Layer 40](../../layer/40/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatParticipantCreator/](https://tl.liveproto.dev/constructor/chatParticipantCreator/)
* Telegram docs : [core.telegram.org/constructor/chatParticipantCreator](https://core.telegram.org/constructor/chatParticipantCreator)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `user_id` | `long` | Required | ID of the user that created the group |
| `rank` | `string` | Optional `flags.0` | The participant's tag |

## Type

[`ChatParticipant`](../../type/ChatParticipant/README.md)

Other constructors of this type : [`chatParticipant`](../../constructor/chatParticipant/README.md) , [`chatParticipantAdmin`](../../constructor/chatParticipantAdmin/README.md)

## Related

[`chatParticipant`](../../constructor/chatParticipant/README.md) , [`chatParticipants`](../../constructor/chatParticipants/README.md) , [`channelParticipantCreator`](../../constructor/channelParticipantCreator/README.md) , [`chatParticipantAdmin`](../../constructor/chatParticipantAdmin/README.md) , [`chatParticipantsForbidden`](../../constructor/chatParticipantsForbidden/README.md) , [`updateChatParticipant`](../../constructor/updateChatParticipant/README.md) , [`updateChatParticipants`](../../constructor/updateChatParticipants/README.md) , [`updateChatParticipantAdd`](../../constructor/updateChatParticipantAdd/README.md)

## Layer history

* [Layer 223](../../layer/223/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Added
