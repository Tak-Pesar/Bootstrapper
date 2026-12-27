[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chat

# chat

Info about a group

```tl
chat#41cbf256 flags:# creator:flags.0?true left:flags.2?true deactivated:flags.5?true call_active:flags.23?true call_not_empty:flags.24?true noforwards:flags.25?true id:long title:string photo:ChatPhoto participants_count:int date:int version:int migrated_to:flags.6?InputChannel admin_rights:flags.14?ChatAdminRights default_banned_rights:flags.18?ChatBannedRights = Chat;
```

* ID : `#41cbf256`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chat/](https://tl.liveproto.dev/constructor/chat/)
* Telegram docs : [core.telegram.org/constructor/chat](https://core.telegram.org/constructor/chat)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `creator` | `true` | Flag `flags.0` | Whether the current user is the creator of the group |
| `left` | `true` | Flag `flags.2` | Whether the current user has left the group |
| `deactivated` | `true` | Flag `flags.5` | Whether the group was migrated |
| `call_active` | `true` | Flag `flags.23` | Whether a group call is currently active |
| `call_not_empty` | `true` | Flag `flags.24` | Whether there's anyone in the group call |
| `noforwards` | `true` | Flag `flags.25` | Whether this group is protected, thus does not allow forwarding messages from it |
| `id` | `long` | Required | ID of the group, see here for more info and the available ID range |
| `title` | `string` | Required | Title |
| `photo` | [`ChatPhoto`](../../type/ChatPhoto/README.md) | Required | Chat photo |
| `participants_count` | `int` | Required | Participant count |
| `date` | `int` | Required | Date of creation of the group |
| `version` | `int` | Required | Used in basic groups to reorder updates and make sure that all of them were received |
| `migrated_to` | [`InputChannel`](../../type/InputChannel/README.md) | Optional `flags.6` | Means this chat was upgraded to a supergroup |
| `admin_rights` | [`ChatAdminRights`](../../type/ChatAdminRights/README.md) | Optional `flags.14` | Admin rights of the user in the group |
| `default_banned_rights` | [`ChatBannedRights`](../../type/ChatBannedRights/README.md) | Optional `flags.18` | Default banned rights of all users in the group |

## Type

[`Chat`](../../type/Chat/README.md)

Other constructors of this type : [`chatEmpty`](../../constructor/chatEmpty/README.md) , [`chatForbidden`](../../constructor/chatForbidden/README.md) , [`channel`](../../constructor/channel/README.md) , [`channelForbidden`](../../constructor/channelForbidden/README.md) , [`communityForbidden`](../../constructor/communityForbidden/README.md) , [`community`](../../constructor/community/README.md)

## Related

[`chatEmpty`](../../constructor/chatEmpty/README.md) , [`chatForbidden`](../../constructor/chatForbidden/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`chatInvite`](../../constructor/chatInvite/README.md) , [`chatOnlines`](../../constructor/chatOnlines/README.md) , [`chatParticipant`](../../constructor/chatParticipant/README.md) , [`chatParticipants`](../../constructor/chatParticipants/README.md) , [`chatPhoto`](../../constructor/chatPhoto/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 122](../../layer/122/README.md) : Changed
* [Layer 93](../../layer/93/README.md) : Changed
* [Layer 41](../../layer/41/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
