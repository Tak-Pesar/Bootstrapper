[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / channelParticipantBanned

# channelParticipantBanned

Banned/kicked user

```tl
channelParticipantBanned#d5f0ad91 flags:# left:flags.0?true peer:Peer kicked_by:long date:int banned_rights:ChatBannedRights rank:flags.2?string = ChannelParticipant;
```

* ID : `#d5f0ad91`
* Schema : API , Layer 233
* Added : [Layer 68](../../layer/68/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channelParticipantBanned/](https://tl.liveproto.dev/constructor/channelParticipantBanned/)
* Telegram docs : [core.telegram.org/constructor/channelParticipantBanned](https://core.telegram.org/constructor/channelParticipantBanned)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `left` | `true` | Flag `flags.0` | Whether the user has left the group |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | The banned peer |
| `kicked_by` | `long` | Required | User was kicked by the specified admin |
| `date` | `int` | Required | When did the user join the group |
| `banned_rights` | [`ChatBannedRights`](../../type/ChatBannedRights/README.md) | Required | Banned rights |
| `rank` | `string` | Optional `flags.2` | The participant's tag |

## Type

[`ChannelParticipant`](../../type/ChannelParticipant/README.md)

Other constructors of this type : [`channelParticipant`](../../constructor/channelParticipant/README.md) , [`channelParticipantSelf`](../../constructor/channelParticipantSelf/README.md) , [`channelParticipantCreator`](../../constructor/channelParticipantCreator/README.md) , [`channelParticipantAdmin`](../../constructor/channelParticipantAdmin/README.md) , [`channelParticipantLeft`](../../constructor/channelParticipantLeft/README.md)

## Related

[`channelParticipantsBanned`](../../constructor/channelParticipantsBanned/README.md) , [`channelParticipant`](../../constructor/channelParticipant/README.md) , [`channelParticipantAdmin`](../../constructor/channelParticipantAdmin/README.md) , [`channelParticipantCreator`](../../constructor/channelParticipantCreator/README.md) , [`channelParticipantLeft`](../../constructor/channelParticipantLeft/README.md) , [`channelParticipantsAdmins`](../../constructor/channelParticipantsAdmins/README.md) , [`channelParticipantsBots`](../../constructor/channelParticipantsBots/README.md) , [`channelParticipantsContacts`](../../constructor/channelParticipantsContacts/README.md)

## Layer history

* [Layer 223](../../layer/223/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 126](../../layer/126/README.md) : Changed
* [Layer 93](../../layer/93/README.md) : Changed
* [Layer 68](../../layer/68/README.md) : Added
