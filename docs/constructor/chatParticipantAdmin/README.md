[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chatParticipantAdmin

# chatParticipantAdmin

Basic group admin (not usable by supergroups)

```tl
chatParticipantAdmin#360d5d2 flags:# user_id:long inviter_id:long date:int rank:flags.0?string = ChatParticipant;
```

* ID : `#0360d5d2`
* Schema : API , Layer 233
* Added : [Layer 40](../../layer/40/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatParticipantAdmin/](https://tl.liveproto.dev/constructor/chatParticipantAdmin/)
* Telegram docs : [core.telegram.org/constructor/chatParticipantAdmin](https://core.telegram.org/constructor/chatParticipantAdmin)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `user_id` | `long` | Required | ID of a group member that is admin |
| `inviter_id` | `long` | Required | ID of the user that added the member to the group |
| `date` | `int` | Required | Date when the user was added |
| `rank` | `string` | Optional `flags.0` | The participant's tag |

## Type

[`ChatParticipant`](../../type/ChatParticipant/README.md)

Other constructors of this type : [`chatParticipant`](../../constructor/chatParticipant/README.md) , [`chatParticipantCreator`](../../constructor/chatParticipantCreator/README.md)

## Related

[`updateChatParticipantAdmin`](../../constructor/updateChatParticipantAdmin/README.md) , [`chatParticipant`](../../constructor/chatParticipant/README.md) , [`chatParticipants`](../../constructor/chatParticipants/README.md) , [`channelParticipantAdmin`](../../constructor/channelParticipantAdmin/README.md) , [`channelParticipantsAdmins`](../../constructor/channelParticipantsAdmins/README.md) , [`chatAdminRights`](../../constructor/chatAdminRights/README.md) , [`chatParticipantCreator`](../../constructor/chatParticipantCreator/README.md) , [`chatParticipantsForbidden`](../../constructor/chatParticipantsForbidden/README.md)

## Layer history

* [Layer 223](../../layer/223/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Added
