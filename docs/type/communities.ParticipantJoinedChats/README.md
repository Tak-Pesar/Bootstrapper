[Overview](../../README.md) / [Types](../../types.md) / [communities](../../types.md#communities) / ParticipantJoinedChats

# communities.ParticipantJoinedChats

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/communities.ParticipantJoinedChats/](https://tl.liveproto.dev/type/communities.ParticipantJoinedChats/)
* Telegram docs : [core.telegram.org/type/communities.ParticipantJoinedChats](https://core.telegram.org/type/communities.ParticipantJoinedChats)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`communities.participantJoinedChats`](../../constructor/communities.participantJoinedChats/README.md) | `#8d78512a` |  |

## Signature

```tl
communities.participantJoinedChats#8d78512a creator_chat_ids:Vector<long> joined_chat_ids:Vector<long> chats:Vector<Chat> users:Vector<User> = communities.ParticipantJoinedChats;
```

## Used by

### Returned by 1

[`communities.getParticipantJoinedChats`](../../method/communities.getParticipantJoinedChats/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
