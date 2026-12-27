[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / groupCallParticipantVideoSourceGroup

# groupCallParticipantVideoSourceGroup

Describes a group of video synchronization source identifiers

```tl
groupCallParticipantVideoSourceGroup#dcb118b7 semantics:string sources:Vector<int> = GroupCallParticipantVideoSourceGroup;
```

* ID : `#dcb118b7`
* Schema : API , Layer 233
* Added : [Layer 129](../../layer/129/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/groupCallParticipantVideoSourceGroup/](https://tl.liveproto.dev/constructor/groupCallParticipantVideoSourceGroup/)
* Telegram docs : [core.telegram.org/constructor/groupCallParticipantVideoSourceGroup](https://core.telegram.org/constructor/groupCallParticipantVideoSourceGroup)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `semantics` | `string` | Required | SDP semantics |
| `sources` | `Vector<int>` | Required | Source IDs |

## Type

[`GroupCallParticipantVideoSourceGroup`](../../type/GroupCallParticipantVideoSourceGroup/README.md)

## Related

[`groupCallParticipantVideo`](../../constructor/groupCallParticipantVideo/README.md) , [`groupCallParticipant`](../../constructor/groupCallParticipant/README.md) , [`updateGroupCallParticipants`](../../constructor/updateGroupCallParticipants/README.md) , [`groupCall`](../../constructor/groupCall/README.md) , [`groupCallDiscarded`](../../constructor/groupCallDiscarded/README.md) , [`groupCallDonor`](../../constructor/groupCallDonor/README.md) , [`groupCallMessage`](../../constructor/groupCallMessage/README.md) , [`inputGroupCall`](../../constructor/inputGroupCall/README.md)

## Layer history

* [Layer 129](../../layer/129/README.md) : Added
