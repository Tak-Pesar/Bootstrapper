[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / groupCallDiscarded

# groupCallDiscarded

Describes an ended group call

```tl
groupCallDiscarded#7780bcb4 id:long access_hash:long duration:int = GroupCall;
```

* ID : `#7780bcb4`
* Schema : API , Layer 233
* Added : [Layer 122](../../layer/122/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/groupCallDiscarded/](https://tl.liveproto.dev/constructor/groupCallDiscarded/)
* Telegram docs : [core.telegram.org/constructor/groupCallDiscarded](https://core.telegram.org/constructor/groupCallDiscarded)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | Group call ID |
| `access_hash` | `long` | Required | Group call access hash |
| `duration` | `int` | Required | Group call duration |

## Type

[`GroupCall`](../../type/GroupCall/README.md)

Other constructors of this type : [`groupCall`](../../constructor/groupCall/README.md)

## Related

[`groupCall`](../../constructor/groupCall/README.md) , [`groupCallDonor`](../../constructor/groupCallDonor/README.md) , [`groupCallMessage`](../../constructor/groupCallMessage/README.md) , [`groupCallParticipant`](../../constructor/groupCallParticipant/README.md) , [`inputGroupCall`](../../constructor/inputGroupCall/README.md) , [`phoneCallDiscarded`](../../constructor/phoneCallDiscarded/README.md) , [`updateGroupCall`](../../constructor/updateGroupCall/README.md) , [`groupCallParticipantVideo`](../../constructor/groupCallParticipantVideo/README.md)

## Layer history

* [Layer 122](../../layer/122/README.md) : Added
