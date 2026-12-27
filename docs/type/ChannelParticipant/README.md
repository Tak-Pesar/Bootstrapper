[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ChannelParticipant

# ChannelParticipant

Channel participant

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ChannelParticipant/](https://tl.liveproto.dev/type/ChannelParticipant/)
* Telegram docs : [core.telegram.org/type/ChannelParticipant](https://core.telegram.org/type/ChannelParticipant)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`channelParticipant`](../../constructor/channelParticipant/README.md) | `#1bd54456` | Channel/supergroup participant |
| [`channelParticipantSelf`](../../constructor/channelParticipantSelf/README.md) | `#a9478a1a` | Myself |
| [`channelParticipantCreator`](../../constructor/channelParticipantCreator/README.md) | `#2fe601d3` | Channel/supergroup creator |
| [`channelParticipantAdmin`](../../constructor/channelParticipantAdmin/README.md) | `#34c3bb53` | Admin |
| [`channelParticipantBanned`](../../constructor/channelParticipantBanned/README.md) | `#d5f0ad91` | Banned/kicked user |
| [`channelParticipantLeft`](../../constructor/channelParticipantLeft/README.md) | `#1b03f006` | A participant that left the channel/supergroup |

## Signature

```tl
channelParticipant#1bd54456 flags:# user_id:long date:int subscription_until_date:flags.0?int rank:flags.2?string = ChannelParticipant;
channelParticipantSelf#a9478a1a flags:# via_request:flags.0?true user_id:long inviter_id:long date:int subscription_until_date:flags.1?int rank:flags.2?string = ChannelParticipant;
channelParticipantCreator#2fe601d3 flags:# user_id:long admin_rights:ChatAdminRights rank:flags.0?string = ChannelParticipant;
channelParticipantAdmin#34c3bb53 flags:# can_edit:flags.0?true self:flags.1?true user_id:long inviter_id:flags.1?long promoted_by:long date:int admin_rights:ChatAdminRights rank:flags.2?string = ChannelParticipant;
channelParticipantBanned#d5f0ad91 flags:# left:flags.0?true peer:Peer kicked_by:long date:int banned_rights:ChatBannedRights rank:flags.2?string = ChannelParticipant;
channelParticipantLeft#1b03f006 peer:Peer = ChannelParticipant;
```

## Used by

### Contained in 7

[`channelAdminLogEventActionParticipantInvite`](../../constructor/channelAdminLogEventActionParticipantInvite/README.md) , [`channelAdminLogEventActionParticipantSubExtend`](../../constructor/channelAdminLogEventActionParticipantSubExtend/README.md) , [`channelAdminLogEventActionParticipantToggleAdmin`](../../constructor/channelAdminLogEventActionParticipantToggleAdmin/README.md) , [`channelAdminLogEventActionParticipantToggleBan`](../../constructor/channelAdminLogEventActionParticipantToggleBan/README.md) , [`channels.channelParticipant`](../../constructor/channels.channelParticipant/README.md) , [`channels.channelParticipants`](../../constructor/channels.channelParticipants/README.md) , [`updateChannelParticipant`](../../constructor/updateChannelParticipant/README.md)

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
