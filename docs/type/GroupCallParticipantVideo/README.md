[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / GroupCallParticipantVideo

# GroupCallParticipantVideo

Info about a video stream

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/GroupCallParticipantVideo/](https://tl.liveproto.dev/type/GroupCallParticipantVideo/)
* Telegram docs : [core.telegram.org/type/GroupCallParticipantVideo](https://core.telegram.org/type/GroupCallParticipantVideo)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`groupCallParticipantVideo`](../../constructor/groupCallParticipantVideo/README.md) | `#67753ac8` | Info about a video stream |

## Signature

```tl
groupCallParticipantVideo#67753ac8 flags:# paused:flags.0?true endpoint:string source_groups:Vector<GroupCallParticipantVideoSourceGroup> audio_source:flags.1?int = GroupCallParticipantVideo;
```

## Used by

### Contained in 1

[`groupCallParticipant`](../../constructor/groupCallParticipant/README.md)

## Layer history

* [Layer 129](../../layer/129/README.md) : Added
