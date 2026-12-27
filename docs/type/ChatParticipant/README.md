[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ChatParticipant

# ChatParticipant

Details of a group member

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ChatParticipant/](https://tl.liveproto.dev/type/ChatParticipant/)
* Telegram docs : [core.telegram.org/type/ChatParticipant](https://core.telegram.org/type/ChatParticipant)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`chatParticipant`](../../constructor/chatParticipant/README.md) | `#38e79fde` | Basic group member (not usable by supergroups) |
| [`chatParticipantCreator`](../../constructor/chatParticipantCreator/README.md) | `#e1f867b8` | Represents the creator of the basic group |
| [`chatParticipantAdmin`](../../constructor/chatParticipantAdmin/README.md) | `#0360d5d2` | Basic group admin (not usable by supergroups) |

## Signature

```tl
chatParticipant#38e79fde flags:# user_id:long inviter_id:long date:int rank:flags.0?string = ChatParticipant;
chatParticipantCreator#e1f867b8 flags:# user_id:long rank:flags.0?string = ChatParticipant;
chatParticipantAdmin#360d5d2 flags:# user_id:long inviter_id:long date:int rank:flags.0?string = ChatParticipant;
```

## Used by

### Contained in 3

[`chatParticipants`](../../constructor/chatParticipants/README.md) , [`chatParticipantsForbidden`](../../constructor/chatParticipantsForbidden/README.md) , [`updateChatParticipant`](../../constructor/updateChatParticipant/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
