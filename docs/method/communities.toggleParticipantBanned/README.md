[Overview](../../README.md) / [Methods](../../methods.md) / [communities](../../methods.md#communities) / toggleParticipantBanned

# communities.toggleParticipantBanned

```tl
communities.toggleParticipantBanned#9967ad0f flags:# unban:flags.0?true community:InputChannel participant:InputPeer = Bool;
```

* ID : `#9967ad0f`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/method/communities.toggleParticipantBanned/](https://tl.liveproto.dev/method/communities.toggleParticipantBanned/)
* Telegram docs : [core.telegram.org/method/communities.toggleParticipantBanned](https://core.telegram.org/method/communities.toggleParticipantBanned)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `unban` | `true` | Flag `flags.0` |  |
| `community` | [`InputChannel`](../../type/InputChannel/README.md) | Required |  |
| `participant` | [`InputPeer`](../../type/InputPeer/README.md) | Required |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`communities.getParticipantJoinedChats`](../../method/communities.getParticipantJoinedChats/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
