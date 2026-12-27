[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ChatAdminRights

# ChatAdminRights

Represents the rights of an admin in a channel/supergroup

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ChatAdminRights/](https://tl.liveproto.dev/type/ChatAdminRights/)
* Telegram docs : [core.telegram.org/type/ChatAdminRights](https://core.telegram.org/type/ChatAdminRights)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`chatAdminRights`](../../constructor/chatAdminRights/README.md) | `#5fb224d5` | Represents the rights of an admin in a channel/supergroup |

## Signature

```tl
chatAdminRights#5fb224d5 flags:# change_info:flags.0?true post_messages:flags.1?true edit_messages:flags.2?true delete_messages:flags.3?true ban_users:flags.4?true invite_users:flags.5?true pin_messages:flags.7?true add_admins:flags.9?true anonymous:flags.10?true manage_call:flags.11?true other:flags.12?true manage_topics:flags.13?true post_stories:flags.14?true edit_stories:flags.15?true delete_stories:flags.16?true manage_direct_messages:flags.17?true manage_ranks:flags.18?true manage_linked_peers:flags.19?true manage_welcome_messages:flags.20?true = ChatAdminRights;
```

## Used by

### Accepted by 3

[`bots.setBotBroadcastDefaultAdminRights`](../../method/bots.setBotBroadcastDefaultAdminRights/README.md) , [`bots.setBotGroupDefaultAdminRights`](../../method/bots.setBotGroupDefaultAdminRights/README.md) , [`channels.editAdmin`](../../method/channels.editAdmin/README.md)

### Contained in 8

[`channel`](../../constructor/channel/README.md) , [`channelParticipantAdmin`](../../constructor/channelParticipantAdmin/README.md) , [`channelParticipantCreator`](../../constructor/channelParticipantCreator/README.md) , [`chat`](../../constructor/chat/README.md) , [`community`](../../constructor/community/README.md) , [`requestPeerTypeBroadcast`](../../constructor/requestPeerTypeBroadcast/README.md) , [`requestPeerTypeChat`](../../constructor/requestPeerTypeChat/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Layer history

* [Layer 93](../../layer/93/README.md) : Added
