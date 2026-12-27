[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / channelParticipantCreator

# channelParticipantCreator

Channel/supergroup creator

```tl
channelParticipantCreator#2fe601d3 flags:# user_id:long admin_rights:ChatAdminRights rank:flags.0?string = ChannelParticipant;
```

* ID : `#2fe601d3`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channelParticipantCreator/](https://tl.liveproto.dev/constructor/channelParticipantCreator/)
* Telegram docs : [core.telegram.org/constructor/channelParticipantCreator](https://core.telegram.org/constructor/channelParticipantCreator)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `user_id` | `long` | Required | User ID |
| `admin_rights` | [`ChatAdminRights`](../../type/ChatAdminRights/README.md) | Required | Creator admin rights |
| `rank` | `string` | Optional `flags.0` | The participant's tag , defaults to "Owner" if not set |

## Type

[`ChannelParticipant`](../../type/ChannelParticipant/README.md)

Other constructors of this type : [`channelParticipant`](../../constructor/channelParticipant/README.md) , [`channelParticipantSelf`](../../constructor/channelParticipantSelf/README.md) , [`channelParticipantAdmin`](../../constructor/channelParticipantAdmin/README.md) , [`channelParticipantBanned`](../../constructor/channelParticipantBanned/README.md) , [`channelParticipantLeft`](../../constructor/channelParticipantLeft/README.md)

## Related

[`channelParticipant`](../../constructor/channelParticipant/README.md) , [`channelParticipantAdmin`](../../constructor/channelParticipantAdmin/README.md) , [`channelParticipantBanned`](../../constructor/channelParticipantBanned/README.md) , [`channelParticipantLeft`](../../constructor/channelParticipantLeft/README.md) , [`channelParticipantsAdmins`](../../constructor/channelParticipantsAdmins/README.md) , [`channelParticipantsBanned`](../../constructor/channelParticipantsBanned/README.md) , [`channelParticipantsBots`](../../constructor/channelParticipantsBots/README.md) , [`channelParticipantsContacts`](../../constructor/channelParticipantsContacts/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Changed
* [Layer 104](../../layer/104/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
