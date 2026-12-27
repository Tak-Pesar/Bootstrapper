[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / groupCallDonor

# groupCallDonor

Describes a live story donor in the donation leaderboard

```tl
groupCallDonor#ee430c85 flags:# top:flags.0?true my:flags.1?true peer_id:flags.3?Peer stars:long = GroupCallDonor;
```

* ID : `#ee430c85`
* Schema : API , Layer 233
* Added : [Layer 217](../../layer/217/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/groupCallDonor/](https://tl.liveproto.dev/constructor/groupCallDonor/)
* Telegram docs : [core.telegram.org/constructor/groupCallDonor](https://core.telegram.org/constructor/groupCallDonor)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `top` | `true` | Flag `flags.0` | Whether this donor is included in the top-donor leaderboard |
| `my` | `true` | Flag `flags.1` | Whether this entry describes the current user's donations |
| `peer_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.3` | Donor displayed in the leaderboard |
| `stars` | `long` | Required | Total Stars donated by this donor |

## Type

[`GroupCallDonor`](../../type/GroupCallDonor/README.md)

## Related

[`groupCall`](../../constructor/groupCall/README.md) , [`groupCallDiscarded`](../../constructor/groupCallDiscarded/README.md) , [`groupCallMessage`](../../constructor/groupCallMessage/README.md) , [`groupCallParticipant`](../../constructor/groupCallParticipant/README.md) , [`inputGroupCall`](../../constructor/inputGroupCall/README.md) , [`updateGroupCall`](../../constructor/updateGroupCall/README.md) , [`groupCallParticipantVideo`](../../constructor/groupCallParticipantVideo/README.md) , [`groupCallStreamChannel`](../../constructor/groupCallStreamChannel/README.md)

## Layer history

* [Layer 219](../../layer/219/README.md) : Changed
* [Layer 217](../../layer/217/README.md) : Added
