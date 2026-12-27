[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chatBannedRights

# chatBannedRights

Represents the rights of a normal user in a supergroup/channel/chat. In this case, the flags are inverted: if set, a flag does not allow a user to do X

```tl
chatBannedRights#9f120418 flags:# view_messages:flags.0?true send_messages:flags.1?true send_media:flags.2?true send_stickers:flags.3?true send_gifs:flags.4?true send_games:flags.5?true send_inline:flags.6?true embed_links:flags.7?true send_polls:flags.8?true change_info:flags.10?true invite_users:flags.15?true pin_messages:flags.17?true manage_topics:flags.18?true send_photos:flags.19?true send_videos:flags.20?true send_roundvideos:flags.21?true send_audios:flags.22?true send_voices:flags.23?true send_docs:flags.24?true send_plain:flags.25?true edit_rank:flags.26?true send_reactions:flags.27?true manage_linked_peers:flags.28?true until_date:int = ChatBannedRights;
```

* ID : `#9f120418`
* Schema : API , Layer 233
* Added : [Layer 93](../../layer/93/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatBannedRights/](https://tl.liveproto.dev/constructor/chatBannedRights/)
* Telegram docs : [core.telegram.org/constructor/chatBannedRights](https://core.telegram.org/constructor/chatBannedRights)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `view_messages` | `true` | Flag `flags.0` | If set, does not allow a user to view messages in a supergroup/channel/chat |
| `send_messages` | `true` | Flag `flags.1` | If set, does not allow a user to send messages in a supergroup/chat |
| `send_media` | `true` | Flag `flags.2` | If set, does not allow a user to send any media in a supergroup/chat |
| `send_stickers` | `true` | Flag `flags.3` | If set, does not allow a user to send stickers in a supergroup/chat |
| `send_gifs` | `true` | Flag `flags.4` | If set, does not allow a user to send gifs in a supergroup/chat |
| `send_games` | `true` | Flag `flags.5` | If set, does not allow a user to send games in a supergroup/chat |
| `send_inline` | `true` | Flag `flags.6` | If set, does not allow a user to use inline bots in a supergroup/chat |
| `embed_links` | `true` | Flag `flags.7` | If set, does not allow a user to embed links in the messages of a supergroup/chat |
| `send_polls` | `true` | Flag `flags.8` | If set, does not allow a user to send polls in a supergroup/chat |
| `change_info` | `true` | Flag `flags.10` | If set, does not allow a user to change the description of a supergroup/chat |
| `invite_users` | `true` | Flag `flags.15` | If set, does not allow a user to invite users in a supergroup/chat |
| `pin_messages` | `true` | Flag `flags.17` | If set, does not allow a user to pin messages in a supergroup/chat |
| `manage_topics` | `true` | Flag `flags.18` | If set, does not allow a user to create, delete or modify forum topics |
| `send_photos` | `true` | Flag `flags.19` | If set, does not allow a user to send photos in a supergroup/chat |
| `send_videos` | `true` | Flag `flags.20` | If set, does not allow a user to send videos in a supergroup/chat |
| `send_roundvideos` | `true` | Flag `flags.21` | If set, does not allow a user to send round videos in a supergroup/chat |
| `send_audios` | `true` | Flag `flags.22` | If set, does not allow a user to send audio files in a supergroup/chat |
| `send_voices` | `true` | Flag `flags.23` | If set, does not allow a user to send voice messages in a supergroup/chat |
| `send_docs` | `true` | Flag `flags.24` | If set, does not allow a user to send documents in a supergroup/chat |
| `send_plain` | `true` | Flag `flags.25` | If set, does not allow a user to send text messages in a supergroup/chat |
| `edit_rank` | `true` | Flag `flags.26` | If set, does not allow a user to edit their own custom tag (rank) in a supergroup/chat |
| `send_reactions` | `true` | Flag `flags.27` | If set, does not allow a user to react to messages in a chat |
| `manage_linked_peers` | `true` | Flag `flags.28` |  |
| `until_date` | `int` | Required | Validity of said permissions (it is considered forever any value less then 30 seconds or more then 366 days) |

## Type

[`ChatBannedRights`](../../type/ChatBannedRights/README.md)

## Related

[`updateChatDefaultBannedRights`](../../constructor/updateChatDefaultBannedRights/README.md) , [`chatAdminRights`](../../constructor/chatAdminRights/README.md) , [`channelAdminLogEventActionDefaultBannedRights`](../../constructor/channelAdminLogEventActionDefaultBannedRights/README.md) , [`chat`](../../constructor/chat/README.md) , [`chatEmpty`](../../constructor/chatEmpty/README.md) , [`chatForbidden`](../../constructor/chatForbidden/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`chatInvite`](../../constructor/chatInvite/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Changed
* [Layer 225](../../layer/225/README.md) : Changed
* [Layer 223](../../layer/223/README.md) : Changed
* [Layer 152](../../layer/152/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 93](../../layer/93/README.md) : Added
