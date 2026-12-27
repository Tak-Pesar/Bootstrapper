[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / groupCallParticipant

# groupCallParticipant

Describes a group call participant and their current state, see applying group call updates

```tl
groupCallParticipant#2a3dc7ac flags:# muted:flags.0?true left:flags.1?true can_self_unmute:flags.2?true just_joined:flags.4?true versioned:flags.5?true min:flags.8?true muted_by_you:flags.9?true volume_by_admin:flags.10?true self:flags.12?true video_joined:flags.15?true peer:Peer date:int active_date:flags.3?int source:int volume:flags.7?int about:flags.11?string raise_hand_rating:flags.13?long video:flags.6?GroupCallParticipantVideo presentation:flags.14?GroupCallParticipantVideo paid_stars_total:flags.16?long = GroupCallParticipant;
```

* ID : `#2a3dc7ac`
* Schema : API , Layer 233
* Added : [Layer 122](../../layer/122/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/groupCallParticipant/](https://tl.liveproto.dev/constructor/groupCallParticipant/)
* Telegram docs : [core.telegram.org/constructor/groupCallParticipant](https://core.telegram.org/constructor/groupCallParticipant)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `muted` | `true` | Flag `flags.0` | Whether the participant is muted |
| `left` | `true` | Flag `flags.1` | Whether the participant left the media layer; in conferences, another participant must then prune them from the E2E blockchain |
| `can_self_unmute` | `true` | Flag `flags.2` | Whether the participant can unmute themselves |
| `just_joined` | `true` | Flag `flags.4` | Whether the participant has just joined |
| `versioned` | `true` | Flag `flags.5` | If set, the application logic for this update is slightly different, see here for more info on the full flow |
| `min` | `true` | Flag `flags.8` | If not set, the volume and muted\_by\_you fields can be safely used to overwrite locally cached information; otherwise, volume will contain valid information only if volume\_by\_admin is set both in the cache and in the received constructor |
| `muted_by_you` | `true` | Flag `flags.9` | Whether this participant was muted by the current user |
| `volume_by_admin` | `true` | Flag `flags.10` | Whether our volume can only changed by an admin |
| `self` | `true` | Flag `flags.12` | Whether this participant is the current user |
| `video_joined` | `true` | Flag `flags.15` | Whether this participant is currently broadcasting video |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | Peer represented by this participant |
| `date` | `int` | Required | When did this participant join the group call |
| `active_date` | `int` | Optional `flags.3` | When was this participant last active in the group call |
| `source` | `int` | Required | Source ID of the participant's main audio stream |
| `volume` | `int` | Optional `flags.7` | Volume, between 1 and 20000; 10000 represents 100% volume. If not set, the volume is set to 100% |
| `about` | `string` | Optional `flags.11` | Info about this participant |
| `raise_hand_rating` | `long` | Optional `flags.13` | Specifies the UI visualization order of peers with raised hands: peers with a higher rating should be showed first in the list |
| `video` | [`GroupCallParticipantVideo`](../../type/GroupCallParticipantVideo/README.md) | Optional `flags.6` | Info about the video stream the participant is currently broadcasting |
| `presentation` | [`GroupCallParticipantVideo`](../../type/GroupCallParticipantVideo/README.md) | Optional `flags.14` | Info about the screen sharing stream the participant is currently broadcasting |
| `paid_stars_total` | `long` | Optional `flags.16` | Total Stars donated by this participant in a live story |

## Type

[`GroupCallParticipant`](../../type/GroupCallParticipant/README.md)

## Related

[`groupCallParticipantVideo`](../../constructor/groupCallParticipantVideo/README.md) , [`updateGroupCallParticipants`](../../constructor/updateGroupCallParticipants/README.md) , [`groupCallParticipantVideoSourceGroup`](../../constructor/groupCallParticipantVideoSourceGroup/README.md) , [`groupCall`](../../constructor/groupCall/README.md) , [`groupCallDiscarded`](../../constructor/groupCallDiscarded/README.md) , [`groupCallDonor`](../../constructor/groupCallDonor/README.md) , [`groupCallMessage`](../../constructor/groupCallMessage/README.md) , [`inputGroupCall`](../../constructor/inputGroupCall/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 129](../../layer/129/README.md) : Changed
* [Layer 128](../../layer/128/README.md) : Changed
* [Layer 127](../../layer/127/README.md) : Changed
* [Layer 125](../../layer/125/README.md) : Changed
* [Layer 123](../../layer/123/README.md) : Changed
* [Layer 122](../../layer/122/README.md) : Added
