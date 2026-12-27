[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ChatParticipants

# ChatParticipants

Contains the full list of members of basic groups ; is NOT usable for supergroups/channels

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ChatParticipants/](https://tl.liveproto.dev/type/ChatParticipants/)
* Telegram docs : [core.telegram.org/type/ChatParticipants](https://core.telegram.org/type/ChatParticipants)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`chatParticipantsForbidden`](../../constructor/chatParticipantsForbidden/README.md) | `#8763d3e1` | The full list of members of basic groups is not available to you, because you were banned |
| [`chatParticipants`](../../constructor/chatParticipants/README.md) | `#3cbc93f8` | Contains the full list of members of basic groups ; is NOT usable for supergroups/channels |

## Signature

```tl
chatParticipantsForbidden#8763d3e1 flags:# chat_id:long self_participant:flags.0?ChatParticipant = ChatParticipants;
chatParticipants#3cbc93f8 chat_id:long participants:Vector<ChatParticipant> version:int = ChatParticipants;
```

## Used by

### Contained in 2

[`chatFull`](../../constructor/chatFull/README.md) , [`updateChatParticipants`](../../constructor/updateChatParticipants/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
