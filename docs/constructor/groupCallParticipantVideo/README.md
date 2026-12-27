[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / groupCallParticipantVideo

# groupCallParticipantVideo

Info about a video stream

```tl
groupCallParticipantVideo#67753ac8 flags:# paused:flags.0?true endpoint:string source_groups:Vector<GroupCallParticipantVideoSourceGroup> audio_source:flags.1?int = GroupCallParticipantVideo;
```

* ID : `#67753ac8`
* Schema : API , Layer 233
* Added : [Layer 129](../../layer/129/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/groupCallParticipantVideo/](https://tl.liveproto.dev/constructor/groupCallParticipantVideo/)
* Telegram docs : [core.telegram.org/constructor/groupCallParticipantVideo](https://core.telegram.org/constructor/groupCallParticipantVideo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `paused` | `true` | Flag `flags.0` | Whether the stream is currently paused |
| `endpoint` | `string` | Required | Endpoint |
| `source_groups` | `Vector<`[`GroupCallParticipantVideoSourceGroup`](../../type/GroupCallParticipantVideoSourceGroup/README.md)`>` | Required | Source groups |
| `audio_source` | `int` | Optional `flags.1` | Audio source ID |

## Type

[`GroupCallParticipantVideo`](../../type/GroupCallParticipantVideo/README.md)

## Related

[`groupCallParticipantVideoSourceGroup`](../../constructor/groupCallParticipantVideoSourceGroup/README.md) , [`groupCallParticipant`](../../constructor/groupCallParticipant/README.md) , [`updateGroupCallParticipants`](../../constructor/updateGroupCallParticipants/README.md) , [`groupCall`](../../constructor/groupCall/README.md) , [`groupCallDiscarded`](../../constructor/groupCallDiscarded/README.md) , [`groupCallDonor`](../../constructor/groupCallDonor/README.md) , [`groupCallMessage`](../../constructor/groupCallMessage/README.md) , [`inputGroupCall`](../../constructor/inputGroupCall/README.md)

## Layer history

* [Layer 131](../../layer/131/README.md) : Changed
* [Layer 129](../../layer/129/README.md) : Added
