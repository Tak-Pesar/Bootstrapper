[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / groupCall

# groupCall

Describes a group call

```tl
groupCall#efb2b617 flags:# join_muted:flags.1?true can_change_join_muted:flags.2?true join_date_asc:flags.6?true schedule_start_subscribed:flags.8?true can_start_video:flags.9?true record_video_active:flags.11?true rtmp_stream:flags.12?true listeners_hidden:flags.13?true conference:flags.14?true creator:flags.15?true messages_enabled:flags.17?true can_change_messages_enabled:flags.18?true min:flags.19?true id:long access_hash:long participants_count:int title:flags.3?string stream_dc_id:flags.4?int record_start_date:flags.5?int schedule_date:flags.7?int unmuted_video_count:flags.10?int unmuted_video_limit:int version:int invite_link:flags.16?string send_paid_messages_stars:flags.20?long default_send_as:flags.21?Peer = GroupCall;
```

* ID : `#efb2b617`
* Schema : API , Layer 233
* Added : [Layer 122](../../layer/122/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/groupCall/](https://tl.liveproto.dev/constructor/groupCall/)
* Telegram docs : [core.telegram.org/constructor/groupCall](https://core.telegram.org/constructor/groupCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `join_muted` | `true` | Flag `flags.1` | Whether the user should be muted upon joining the call. Must be ignored if the min flag is set |
| `can_change_join_muted` | `true` | Flag `flags.2` | Whether the current user can change the value of the join\_muted flag using [phone.toggleGroupCallSettings](../../method/phone.toggleGroupCallSettings/README.md). Must be ignored if the min flag is set |
| `join_date_asc` | `true` | Flag `flags.6` | Specifies the ordering to use when locally sorting by date and displaying in the UI group call participants. Set only when the call is created and never changed afterwards, so it is not applied from a min constructor |
| `schedule_start_subscribed` | `true` | Flag `flags.8` | Whether we subscribed to the scheduled call. Must be ignored if the min flag is set |
| `can_start_video` | `true` | Flag `flags.9` | Whether you can start streaming video into the call. Must be ignored if the min flag is set |
| `record_video_active` | `true` | Flag `flags.11` | Whether the group call is currently being recorded |
| `rtmp_stream` | `true` | Flag `flags.12` | Whether this call uses RTMP livestream mode |
| `listeners_hidden` | `true` | Flag `flags.13` | Whether the listeners list is hidden and cannot be fetched using [phone.getGroupParticipants](../../method/phone.getGroupParticipants/README.md). The [phone.groupParticipants](../../constructor/phone.groupParticipants/README.md).count and groupCall.participants\_count counters will still include listeners |
| `conference` | `true` | Flag `flags.14` | Whether this is an E2E conference call |
| `creator` | `true` | Flag `flags.15` | Whether the current user created this group call. Must be ignored if the min flag is set |
| `messages_enabled` | `true` | Flag `flags.17` | Whether the in-call message overlay is enabled |
| `can_change_messages_enabled` | `true` | Flag `flags.18` | Whether the current user may enable or disable the in-call message overlay . Must be ignored if the min flag is set |
| `min` | `true` | Flag `flags.19` | Whether this is a partial constructor that must be merged into a previously cached non-min constructor, following the rules described above |
| `id` | `long` | Required | Group call ID |
| `access_hash` | `long` | Required | Group call access hash |
| `participants_count` | `int` | Required | Participant count |
| `title` | `string` | Optional `flags.3` | Group call title |
| `stream_dc_id` | `int` | Optional `flags.4` | Media DC ID to use for RTMP stream requests . Must be ignored if the min flag is set |
| `record_start_date` | `int` | Optional `flags.5` | When was the recording started |
| `schedule_date` | `int` | Optional `flags.7` | When is the call scheduled to start |
| `unmuted_video_count` | `int` | Optional `flags.10` | Number of people currently streaming video into the call. Must be ignored if the min flag is set |
| `unmuted_video_limit` | `int` | Required | Maximum number of people allowed to stream video into the call. Must be ignored if the min flag is set |
| `version` | `int` | Required | Revision used to apply group call updates |
| `invite_link` | `string` | Optional `flags.16` | Invitation link for a conference call . Must be ignored if the min flag is set |
| `send_paid_messages_stars` | `long` | Optional `flags.20` | Minimum Stars donation required from users other than the live story owner to send a paid comment ; 0 or no value allows free comments |
| `default_send_as` | [`Peer`](../../type/Peer/README.md) | Optional `flags.21` | Default peer displayed as the author of live story comments and reactions . Must be ignored if the min flag is set |

## Type

[`GroupCall`](../../type/GroupCall/README.md)

Other constructors of this type : [`groupCallDiscarded`](../../constructor/groupCallDiscarded/README.md)

## Related

[`groupCallDiscarded`](../../constructor/groupCallDiscarded/README.md) , [`groupCallDonor`](../../constructor/groupCallDonor/README.md) , [`groupCallMessage`](../../constructor/groupCallMessage/README.md) , [`groupCallParticipant`](../../constructor/groupCallParticipant/README.md) , [`inputGroupCall`](../../constructor/inputGroupCall/README.md) , [`updateGroupCall`](../../constructor/updateGroupCall/README.md) , [`groupCallParticipantVideo`](../../constructor/groupCallParticipantVideo/README.md) , [`groupCallStreamChannel`](../../constructor/groupCallStreamChannel/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 216](../../layer/216/README.md) : Changed
* [Layer 202](../../layer/202/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 139](../../layer/139/README.md) : Changed
* [Layer 132](../../layer/132/README.md) : Changed
* [Layer 131](../../layer/131/README.md) : Changed
* [Layer 129](../../layer/129/README.md) : Changed
* [Layer 127](../../layer/127/README.md) : Changed
* [Layer 125](../../layer/125/README.md) : Changed
* [Layer 122](../../layer/122/README.md) : Added
