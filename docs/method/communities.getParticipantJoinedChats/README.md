[Overview](../../README.md) / [Methods](../../methods.md) / [communities](../../methods.md#communities) / getParticipantJoinedChats

# communities.getParticipantJoinedChats

```tl
communities.getParticipantJoinedChats#f87eabab community:InputChannel participant:InputPeer = communities.ParticipantJoinedChats;
```

* ID : `#f87eabab`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/method/communities.getParticipantJoinedChats/](https://tl.liveproto.dev/method/communities.getParticipantJoinedChats/)
* Telegram docs : [core.telegram.org/method/communities.getParticipantJoinedChats](https://core.telegram.org/method/communities.getParticipantJoinedChats)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `community` | [`InputChannel`](../../type/InputChannel/README.md) | Required |  |
| `participant` | [`InputPeer`](../../type/InputPeer/README.md) | Required |  |

## Result

[`communities.ParticipantJoinedChats`](../../type/communities.ParticipantJoinedChats/README.md)

Constructors that can be returned : [`communities.participantJoinedChats`](../../constructor/communities.participantJoinedChats/README.md)

## Related

[`communities.getJoinedCommunities`](../../method/communities.getJoinedCommunities/README.md) , [`communities.toggleParticipantBanned`](../../method/communities.toggleParticipantBanned/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
