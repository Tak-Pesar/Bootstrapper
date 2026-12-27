[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chatParticipantsForbidden

# chatParticipantsForbidden

The full list of members of basic groups is not available to you, because you were banned

```tl
chatParticipantsForbidden#8763d3e1 flags:# chat_id:long self_participant:flags.0?ChatParticipant = ChatParticipants;
```

* ID : `#8763d3e1`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatParticipantsForbidden/](https://tl.liveproto.dev/constructor/chatParticipantsForbidden/)
* Telegram docs : [core.telegram.org/constructor/chatParticipantsForbidden](https://core.telegram.org/constructor/chatParticipantsForbidden)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `chat_id` | `long` | Required | Group ID |
| `self_participant` | [`ChatParticipant`](../../type/ChatParticipant/README.md) | Optional `flags.0` | Info about the group membership of the current user |

## Type

[`ChatParticipants`](../../type/ChatParticipants/README.md)

Other constructors of this type : [`chatParticipants`](../../constructor/chatParticipants/README.md)

## Related

[`chatForbidden`](../../constructor/chatForbidden/README.md) , [`chatParticipant`](../../constructor/chatParticipant/README.md) , [`chatParticipants`](../../constructor/chatParticipants/README.md) , [`chatParticipantAdmin`](../../constructor/chatParticipantAdmin/README.md) , [`chatParticipantCreator`](../../constructor/chatParticipantCreator/README.md) , [`updateChatParticipant`](../../constructor/updateChatParticipant/README.md) , [`updateChatParticipants`](../../constructor/updateChatParticipants/README.md) , [`updateChatParticipantAdd`](../../constructor/updateChatParticipantAdd/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 37](../../layer/37/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
