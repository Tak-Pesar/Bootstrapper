[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / channelParticipantAdmin

# channelParticipantAdmin

Admin

```tl
channelParticipantAdmin#34c3bb53 flags:# can_edit:flags.0?true self:flags.1?true user_id:long inviter_id:flags.1?long promoted_by:long date:int admin_rights:ChatAdminRights rank:flags.2?string = ChannelParticipant;
```

* ID : `#34c3bb53`
* Schema : API , Layer 233
* Added : [Layer 68](../../layer/68/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channelParticipantAdmin/](https://tl.liveproto.dev/constructor/channelParticipantAdmin/)
* Telegram docs : [core.telegram.org/constructor/channelParticipantAdmin](https://core.telegram.org/constructor/channelParticipantAdmin)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `can_edit` | `true` | Flag `flags.0` | Can this admin promote other admins with the same permissions? |
| `self` | `true` | Flag `flags.1` | Is this the current user |
| `user_id` | `long` | Required | Admin user ID |
| `inviter_id` | `long` | Optional `flags.1` | User that invited the admin to the channel/group |
| `promoted_by` | `long` | Required | User that promoted the user to admin |
| `date` | `int` | Required | When did the user join |
| `admin_rights` | [`ChatAdminRights`](../../type/ChatAdminRights/README.md) | Required | Admin rights |
| `rank` | `string` | Optional `flags.2` | The participant's tag , defaults to "Admin" if not set |

## Type

[`ChannelParticipant`](../../type/ChannelParticipant/README.md)

Other constructors of this type : [`channelParticipant`](../../constructor/channelParticipant/README.md) , [`channelParticipantSelf`](../../constructor/channelParticipantSelf/README.md) , [`channelParticipantCreator`](../../constructor/channelParticipantCreator/README.md) , [`channelParticipantBanned`](../../constructor/channelParticipantBanned/README.md) , [`channelParticipantLeft`](../../constructor/channelParticipantLeft/README.md)

## Related

[`channelParticipantsAdmins`](../../constructor/channelParticipantsAdmins/README.md) , [`channelAdminLogEventActionParticipantInvite`](../../constructor/channelAdminLogEventActionParticipantInvite/README.md) , [`channelAdminLogEventActionParticipantJoin`](../../constructor/channelAdminLogEventActionParticipantJoin/README.md) , [`channelAdminLogEventActionParticipantLeave`](../../constructor/channelAdminLogEventActionParticipantLeave/README.md) , [`channelAdminLogEventActionParticipantMute`](../../constructor/channelAdminLogEventActionParticipantMute/README.md) , [`channelAdminLogEventActionParticipantUnmute`](../../constructor/channelAdminLogEventActionParticipantUnmute/README.md) , [`channelAdminLogEventActionParticipantVolume`](../../constructor/channelAdminLogEventActionParticipantVolume/README.md) , [`channelAdminLogEventActionParticipantEditRank`](../../constructor/channelAdminLogEventActionParticipantEditRank/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 104](../../layer/104/README.md) : Changed
* [Layer 93](../../layer/93/README.md) : Changed
* [Layer 68](../../layer/68/README.md) : Added
