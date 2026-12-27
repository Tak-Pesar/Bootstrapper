[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chatParticipants

# chatParticipants

Contains the full list of members of basic groups ; is NOT usable for supergroups/channels

```tl
chatParticipants#3cbc93f8 chat_id:long participants:Vector<ChatParticipant> version:int = ChatParticipants;
```

* ID : `#3cbc93f8`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatParticipants/](https://tl.liveproto.dev/constructor/chatParticipants/)
* Telegram docs : [core.telegram.org/constructor/chatParticipants](https://core.telegram.org/constructor/chatParticipants)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chat_id` | `long` | Required | Group identifier |
| `participants` | `Vector<`[`ChatParticipant`](../../type/ChatParticipant/README.md)`>` | Required | List of group members |
| `version` | `int` | Required | Group version number |

## Type

[`ChatParticipants`](../../type/ChatParticipants/README.md)

Other constructors of this type : [`chatParticipantsForbidden`](../../constructor/chatParticipantsForbidden/README.md)

## Related

[`chatParticipant`](../../constructor/chatParticipant/README.md) , [`chatParticipantAdmin`](../../constructor/chatParticipantAdmin/README.md) , [`chatParticipantCreator`](../../constructor/chatParticipantCreator/README.md) , [`chatParticipantsForbidden`](../../constructor/chatParticipantsForbidden/README.md) , [`updateChatParticipant`](../../constructor/updateChatParticipant/README.md) , [`updateChatParticipants`](../../constructor/updateChatParticipants/README.md) , [`updateChatParticipantAdd`](../../constructor/updateChatParticipantAdd/README.md) , [`updateChatParticipantAdmin`](../../constructor/updateChatParticipantAdmin/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
