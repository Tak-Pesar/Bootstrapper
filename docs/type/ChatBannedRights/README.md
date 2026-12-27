[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ChatBannedRights

# ChatBannedRights

Represents the rights of a normal user in a supergroup/channel/chat

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ChatBannedRights/](https://tl.liveproto.dev/type/ChatBannedRights/)
* Telegram docs : [core.telegram.org/type/ChatBannedRights](https://core.telegram.org/type/ChatBannedRights)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`chatBannedRights`](../../constructor/chatBannedRights/README.md) | `#9f120418` | Represents the rights of a normal user in a supergroup/channel/chat. In this case, the flags are inverted: if set, a flag does not allow a user to do… |

## Signature

```tl
chatBannedRights#9f120418 flags:# view_messages:flags.0?true send_messages:flags.1?true send_media:flags.2?true send_stickers:flags.3?true send_gifs:flags.4?true send_games:flags.5?true send_inline:flags.6?true embed_links:flags.7?true send_polls:flags.8?true change_info:flags.10?true invite_users:flags.15?true pin_messages:flags.17?true manage_topics:flags.18?true send_photos:flags.19?true send_videos:flags.20?true send_roundvideos:flags.21?true send_audios:flags.22?true send_voices:flags.23?true send_docs:flags.24?true send_plain:flags.25?true edit_rank:flags.26?true send_reactions:flags.27?true manage_linked_peers:flags.28?true until_date:int = ChatBannedRights;
```

## Used by

### Accepted by 2

[`channels.editBanned`](../../method/channels.editBanned/README.md) , [`messages.editChatDefaultBannedRights`](../../method/messages.editChatDefaultBannedRights/README.md)

### Contained in 6

[`channel`](../../constructor/channel/README.md) , [`channelAdminLogEventActionDefaultBannedRights`](../../constructor/channelAdminLogEventActionDefaultBannedRights/README.md) , [`channelParticipantBanned`](../../constructor/channelParticipantBanned/README.md) , [`chat`](../../constructor/chat/README.md) , [`community`](../../constructor/community/README.md) , [`updateChatDefaultBannedRights`](../../constructor/updateChatDefaultBannedRights/README.md)

## Layer history

* [Layer 93](../../layer/93/README.md) : Added
