[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chatAdminRights

# chatAdminRights

Represents the rights of an admin in a channel/supergroup

```tl
chatAdminRights#5fb224d5 flags:# change_info:flags.0?true post_messages:flags.1?true edit_messages:flags.2?true delete_messages:flags.3?true ban_users:flags.4?true invite_users:flags.5?true pin_messages:flags.7?true add_admins:flags.9?true anonymous:flags.10?true manage_call:flags.11?true other:flags.12?true manage_topics:flags.13?true post_stories:flags.14?true edit_stories:flags.15?true delete_stories:flags.16?true manage_direct_messages:flags.17?true manage_ranks:flags.18?true manage_linked_peers:flags.19?true manage_welcome_messages:flags.20?true = ChatAdminRights;
```

* ID : `#5fb224d5`
* Schema : API , Layer 233
* Added : [Layer 93](../../layer/93/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatAdminRights/](https://tl.liveproto.dev/constructor/chatAdminRights/)
* Telegram docs : [core.telegram.org/constructor/chatAdminRights](https://core.telegram.org/constructor/chatAdminRights)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `change_info` | `true` | Flag `flags.0` | If set, allows the admin to modify the description of the channel/supergroup |
| `post_messages` | `true` | Flag `flags.1` | If set, allows the admin to post messages in the channel |
| `edit_messages` | `true` | Flag `flags.2` | If set, allows the admin to also edit messages from other admins in the channel |
| `delete_messages` | `true` | Flag `flags.3` | If set, allows the admin to also delete messages from other admins in the channel |
| `ban_users` | `true` | Flag `flags.4` | If set, allows the admin to ban users from the channel/supergroup |
| `invite_users` | `true` | Flag `flags.5` | If set, allows the admin to invite users in the channel/supergroup |
| `pin_messages` | `true` | Flag `flags.7` | If set, allows the admin to pin messages in the channel/supergroup |
| `add_admins` | `true` | Flag `flags.9` | If set, allows the admin to add other admins with the same (or more limited) permissions in the channel/supergroup |
| `anonymous` | `true` | Flag `flags.10` | Whether this admin is anonymous |
| `manage_call` | `true` | Flag `flags.11` | If set, allows the admin to create and administer video chats/livestreams |
| `other` | `true` | Flag `flags.12` | Set this flag if none of the other flags are set, but you still want the user to be an admin: if this or any of the other flags are set, the admin can get the chat admin log, get chat statistics, get message statistics in channels, get channel members, see anonymous administrators in supergroups and ignore slow mode |
| `manage_topics` | `true` | Flag `flags.13` | If set, allows the admin to create, delete or modify forum topics |
| `post_stories` | `true` | Flag `flags.14` | If set, allows the admin to post stories as the channel |
| `edit_stories` | `true` | Flag `flags.15` | If set, allows the admin to edit stories posted by the other admins of the channel |
| `delete_stories` | `true` | Flag `flags.16` | If set, allows the admin to delete stories posted by the other admins of the channel |
| `manage_direct_messages` | `true` | Flag `flags.17` | If set, allows the admin to manage the direct messages monoforum and decline suggested posts |
| `manage_ranks` | `true` | Flag `flags.18` | If set, allows the admin to modify the member tag of any user |
| `manage_linked_peers` | `true` | Flag `flags.19` |  |
| `manage_welcome_messages` | `true` | Flag `flags.20` |  |

## Type

[`ChatAdminRights`](../../type/ChatAdminRights/README.md)

## Related

[`chatBannedRights`](../../constructor/chatBannedRights/README.md) , [`chatParticipantAdmin`](../../constructor/chatParticipantAdmin/README.md) , [`chatAdminWithInvites`](../../constructor/chatAdminWithInvites/README.md) , [`updateChatParticipantAdmin`](../../constructor/updateChatParticipantAdmin/README.md) , [`botCommandScopeChatAdmins`](../../constructor/botCommandScopeChatAdmins/README.md) , [`updateChatDefaultBannedRights`](../../constructor/updateChatDefaultBannedRights/README.md) , [`channelAdminLogEventActionChangeLinkedChat`](../../constructor/channelAdminLogEventActionChangeLinkedChat/README.md) , [`channelAdminLogEventActionDefaultBannedRights`](../../constructor/channelAdminLogEventActionDefaultBannedRights/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Changed
* [Layer 228](../../layer/228/README.md) : Changed
* [Layer 223](../../layer/223/README.md) : Changed
* [Layer 206](../../layer/206/README.md) : Changed
* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 124](../../layer/124/README.md) : Changed
* [Layer 122](../../layer/122/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Changed
* [Layer 93](../../layer/93/README.md) : Added
