[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chatFull

# chatFull

Full info about a basic group

```tl
chatFull#2633421b flags:# can_set_username:flags.7?true has_scheduled:flags.8?true translations_disabled:flags.19?true has_welcome_messages:flags.21?true id:long about:string participants:ChatParticipants chat_photo:flags.2?Photo notify_settings:PeerNotifySettings exported_invite:flags.13?ExportedChatInvite bot_info:flags.3?Vector<BotInfo> pinned_msg_id:flags.6?int folder_id:flags.11?int call:flags.12?InputGroupCall ttl_period:flags.14?int groupcall_default_join_as:flags.15?Peer theme_emoticon:flags.16?string requests_pending:flags.17?int recent_requesters:flags.17?Vector<long> available_reactions:flags.18?ChatReactions reactions_limit:flags.20?int = ChatFull;
```

* ID : `#2633421b`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatFull/](https://tl.liveproto.dev/constructor/chatFull/)
* Telegram docs : [core.telegram.org/constructor/chatFull](https://core.telegram.org/constructor/chatFull)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `can_set_username` | `true` | Flag `flags.7` | Can we change the username of this chat |
| `has_scheduled` | `true` | Flag `flags.8` | Whether scheduled messages are available |
| `translations_disabled` | `true` | Flag `flags.19` | Whether the real-time chat translation popup should be hidden |
| `has_welcome_messages` | `true` | Flag `flags.21` |  |
| `id` | `long` | Required | ID of the chat |
| `about` | `string` | Required | About string for this chat |
| `participants` | [`ChatParticipants`](../../type/ChatParticipants/README.md) | Required | Participant list |
| `chat_photo` | [`Photo`](../../type/Photo/README.md) | Optional `flags.2` | Chat photo |
| `notify_settings` | [`PeerNotifySettings`](../../type/PeerNotifySettings/README.md) | Required | Notification settings |
| `exported_invite` | [`ExportedChatInvite`](../../type/ExportedChatInvite/README.md) | Optional `flags.13` | Chat invite |
| `bot_info` | `Vector<`[`BotInfo`](../../type/BotInfo/README.md)`>` | Optional `flags.3` | Info about bots that are in this chat |
| `pinned_msg_id` | `int` | Optional `flags.6` | Message ID of the last pinned message |
| `folder_id` | `int` | Optional `flags.11` | Peer folder ID, for more info click here |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Optional `flags.12` | Active or scheduled video chat associated with this basic group |
| `ttl_period` | `int` | Optional `flags.14` | Time-To-Live of messages sent by the current user to this chat |
| `groupcall_default_join_as` | [`Peer`](../../type/Peer/README.md) | Optional `flags.15` | Explicitly saved default peer used to join this group's video chat ; if absent, the current user is used |
| `theme_emoticon` | `string` | Optional `flags.16` | Emoji representing a specific chat theme |
| `requests_pending` | `int` | Optional `flags.17` | Pending join requests |
| `recent_requesters` | `Vector<long>` | Optional `flags.17` | IDs of users who requested to join recently |
| `available_reactions` | [`ChatReactions`](../../type/ChatReactions/README.md) | Optional `flags.18` | Allowed message reactions |
| `reactions_limit` | `int` | Optional `flags.20` | This flag may be used to impose a custom limit of unique reactions (i.e. a customizable version of appConfig.reactions\_uniq\_max) |

## Type

[`ChatFull`](../../type/ChatFull/README.md)

Other constructors of this type : [`channelFull`](../../constructor/channelFull/README.md) , [`communityFull`](../../constructor/communityFull/README.md)

## Related

[`chat`](../../constructor/chat/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`chatEmpty`](../../constructor/chatEmpty/README.md) , [`chatForbidden`](../../constructor/chatForbidden/README.md) , [`chatInvite`](../../constructor/chatInvite/README.md) , [`chatOnlines`](../../constructor/chatOnlines/README.md) , [`chatParticipant`](../../constructor/chatParticipant/README.md) , [`chatParticipants`](../../constructor/chatParticipants/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Changed
* [Layer 178](../../layer/178/README.md) : Changed
* [Layer 152](../../layer/152/README.md) : Changed
* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 136](../../layer/136/README.md) : Changed
* [Layer 134](../../layer/134/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 132](../../layer/132/README.md) : Changed
* [Layer 125](../../layer/125/README.md) : Changed
* [Layer 124](../../layer/124/README.md) : Changed
* [Layer 123](../../layer/123/README.md) : Changed
* [Layer 122](../../layer/122/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Changed
* [Layer 99](../../layer/99/README.md) : Changed
* [Layer 93](../../layer/93/README.md) : Changed
* [Layer 87](../../layer/87/README.md) : Changed
* [Layer 31](../../layer/31/README.md) : Changed
* [Layer 28](../../layer/28/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
