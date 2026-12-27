[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / channelFull

# channelFull

Full info about a channel, supergroup or gigagroup

```tl
channelFull#c4c4dd40 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true flags2:# can_delete_channel:flags2.0?true antispam:flags2.1?true participants_hidden:flags2.2?true translations_disabled:flags2.3?true stories_pinned_available:flags2.5?true view_forum_as_messages:flags2.6?true restricted_sponsored:flags2.11?true can_view_revenue:flags2.12?true paid_media_allowed:flags2.14?true can_view_stars_revenue:flags2.15?true paid_reactions_available:flags2.16?true stargifts_available:flags2.19?true paid_messages_available:flags2.20?true has_welcome_messages:flags2.24?true id:long about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?long migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?long location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer theme_emoticon:flags.27?string requests_pending:flags.28?int recent_requesters:flags.28?Vector<long> default_send_as:flags.29?Peer available_reactions:flags.30?ChatReactions reactions_limit:flags2.13?int stories:flags2.4?PeerStories wallpaper:flags2.7?WallPaper boosts_applied:flags2.8?int boosts_unrestrict:flags2.9?int emojiset:flags2.10?StickerSet bot_verification:flags2.17?BotVerification stargifts_count:flags2.18?int send_paid_messages_stars:flags2.21?long main_tab:flags2.22?ProfileTab guard_bot_id:flags2.23?long share_theme:flags2.25?ShareTheme = ChatFull;
```

* ID : `#c4c4dd40`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channelFull/](https://tl.liveproto.dev/constructor/channelFull/)
* Telegram docs : [core.telegram.org/constructor/channelFull](https://core.telegram.org/constructor/channelFull)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `can_view_participants` | `true` | Flag `flags.3` | Can we view the participant list? |
| `can_set_username` | `true` | Flag `flags.6` | Can we set the channel's username? |
| `can_set_stickers` | `true` | Flag `flags.7` | Can we associate a stickerpack to the supergroup? |
| `hidden_prehistory` | `true` | Flag `flags.10` | Is the history before we joined hidden to us? |
| `can_set_location` | `true` | Flag `flags.16` | Can we set the geolocation of this group (for geogroups) |
| `has_scheduled` | `true` | Flag `flags.19` | Whether scheduled messages are available |
| `can_view_stats` | `true` | Flag `flags.20` | Can the user view channel/supergroup statistics |
| `blocked` | `true` | Flag `flags.22` | Whether any anonymous admin of this supergroup was blocked: if set, you won't receive messages from anonymous group admins in discussion replies via @replies |
| `flags2` | `#` | Bit field | Flags, see TL conditional fields |
| `can_delete_channel` | `true` | Flag `flags2.0` | Can we delete this channel? |
| `antispam` | `true` | Flag `flags2.1` | Whether native antispam functionality is enabled in this supergroup |
| `participants_hidden` | `true` | Flag `flags2.2` | Whether the participant list is hidden |
| `translations_disabled` | `true` | Flag `flags2.3` | Whether the real-time chat translation popup should be hidden |
| `stories_pinned_available` | `true` | Flag `flags2.5` | Whether this user has some pinned stories |
| `view_forum_as_messages` | `true` | Flag `flags2.6` | Users may also choose to display messages from all topics of a forum as if they were sent to a normal group, using a "View as messages" setting in the local client. This setting only affects the current account, and is synced to other logged in sessions using the [channels.toggleViewForumAsMessages](../../method/channels.toggleViewForumAsMessages/README.md) method; invoking this method will update the value of this flag |
| `restricted_sponsored` | `true` | Flag `flags2.11` | Whether ads on this channel were disabled as specified here (this flag is only visible to the owner of the channel) |
| `can_view_revenue` | `true` | Flag `flags2.12` | If set, this user can view ad revenue statistics for this channel |
| `paid_media_allowed` | `true` | Flag `flags2.14` | Whether the current user can send or forward paid media to this channel |
| `can_view_stars_revenue` | `true` | Flag `flags2.15` | If set, this user can view Telegram Star revenue statistics for this channel |
| `paid_reactions_available` | `true` | Flag `flags2.16` | If set, users may send paid Telegram Star reactions to messages of this channel |
| `stargifts_available` | `true` | Flag `flags2.19` | If set, users may send Gifts to this channel |
| `paid_messages_available` | `true` | Flag `flags2.20` | If set, admins may enable enable paid messages in this supergroup |
| `has_welcome_messages` | `true` | Flag `flags2.24` |  |
| `id` | `long` | Required | ID of the channel |
| `about` | `string` | Required | Info about the channel |
| `participants_count` | `int` | Optional `flags.0` | Number of participants of the channel |
| `admins_count` | `int` | Optional `flags.1` | Number of channel admins |
| `kicked_count` | `int` | Optional `flags.2` | Number of users kicked from the channel |
| `banned_count` | `int` | Optional `flags.2` | Number of users banned from the channel |
| `online_count` | `int` | Optional `flags.13` | Number of users currently online |
| `read_inbox_max_id` | `int` | Required | Position up to which all incoming messages are read |
| `read_outbox_max_id` | `int` | Required | Position up to which all outgoing messages are read |
| `unread_count` | `int` | Required | Count of unread messages |
| `chat_photo` | [`Photo`](../../type/Photo/README.md) | Required | Channel picture |
| `notify_settings` | [`PeerNotifySettings`](../../type/PeerNotifySettings/README.md) | Required | Notification settings |
| `exported_invite` | [`ExportedChatInvite`](../../type/ExportedChatInvite/README.md) | Optional `flags.23` | Invite link |
| `bot_info` | `Vector<`[`BotInfo`](../../type/BotInfo/README.md)`>` | Required | Info about bots in the channel/supergroup |
| `migrated_from_chat_id` | `long` | Optional `flags.4` | The chat ID from which this group was migrated |
| `migrated_from_max_id` | `int` | Optional `flags.4` | The message ID in the original chat at which this group was migrated |
| `pinned_msg_id` | `int` | Optional `flags.5` | Message ID of the last pinned message |
| `stickerset` | [`StickerSet`](../../type/StickerSet/README.md) | Optional `flags.8` | Associated stickerset |
| `available_min_id` | `int` | Optional `flags.9` | Identifier of a maximum unavailable message in a channel due to hidden history |
| `folder_id` | `int` | Optional `flags.11` | Peer folder ID, for more info click here |
| `linked_chat_id` | `long` | Optional `flags.14` | ID of the linked discussion chat for channels (and vice versa, the ID of the linked channel for discussion chats) |
| `location` | [`ChannelLocation`](../../type/ChannelLocation/README.md) | Optional `flags.15` | Location of the geogroup |
| `slowmode_seconds` | `int` | Optional `flags.17` | If specified, users in supergroups will only be able to send one message every slowmode\_seconds seconds |
| `slowmode_next_send_date` | `int` | Optional `flags.18` | Indicates when the user will be allowed to send another message in the supergroup (unixtime) |
| `stats_dc` | `int` | Optional `flags.12` | If set, specifies the DC to use for fetching channel statistics |
| `pts` | `int` | Required | Latest PTS for this channel |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Optional `flags.21` | Active or scheduled video chat/livestream associated with this supergroup/channel |
| `ttl_period` | `int` | Optional `flags.24` | Time-To-Live of messages in this channel or supergroup |
| `pending_suggestions` | `Vector<string>` | Optional `flags.25` | A list of suggested actions for the supergroup admin, see here for more info |
| `groupcall_default_join_as` | [`Peer`](../../type/Peer/README.md) | Optional `flags.26` | Explicitly saved default peer used to join this supergroup/channel's video chat/livestream ; if absent, the current user is used |
| `theme_emoticon` | `string` | Optional `flags.27` | Emoji representing a specific chat theme |
| `requests_pending` | `int` | Optional `flags.28` | Pending join requests |
| `recent_requesters` | `Vector<long>` | Optional `flags.28` | IDs of users who requested to join recently |
| `default_send_as` | [`Peer`](../../type/Peer/README.md) | Optional `flags.29` | Default peer used for sending messages to this channel |
| `available_reactions` | [`ChatReactions`](../../type/ChatReactions/README.md) | Optional `flags.30` | Allowed message reactions |
| `reactions_limit` | `int` | Optional `flags2.13` | This flag may be used to impose a custom limit of unique reactions (i.e. a customizable version of appConfig.reactions\_uniq\_max) |
| `stories` | [`PeerStories`](../../type/PeerStories/README.md) | Optional `flags2.4` | Channel stories |
| `wallpaper` | [`WallPaper`](../../type/WallPaper/README.md) | Optional `flags2.7` | Wallpaper |
| `boosts_applied` | `int` | Optional `flags2.8` | The number of boosts the current user has applied to the current supergroup |
| `boosts_unrestrict` | `int` | Optional `flags2.9` | The number of boosts this supergroup requires to bypass slowmode and other restrictions, see here for more info |
| `emojiset` | [`StickerSet`](../../type/StickerSet/README.md) | Optional `flags2.10` | Custom emoji stickerset associated to the current supergroup, set using [channels.setEmojiStickers](../../method/channels.setEmojiStickers/README.md) after reaching the appropriate boost level, see here for more info |
| `bot_verification` | [`BotVerification`](../../type/BotVerification/README.md) | Optional `flags2.17` | Bot verification icon |
| `stargifts_count` | `int` | Optional `flags2.18` | Admins with [chatAdminRights](../../constructor/chatAdminRights/README.md).post\_messages rights will see the total number of received gifts, everyone else will see the number of gifts added to the channel's profile |
| `send_paid_messages_stars` | `long` | Optional `flags2.21` | If set and bigger than 0, this supergroup, monoforum or the monoforum associated to this channel has enabled paid messages and we must pay the specified amount of Stars to send messages to it, see here for the full flow. This flag will be set both for the monoforum and for channelFull of the associated channel). If set and equal to 0, the monoforum requires payment in general but we were exempted from paying |
| `main_tab` | [`ProfileTab`](../../type/ProfileTab/README.md) | Optional `flags2.22` | The main tab for the channel's profile, see here for more info |
| `guard_bot_id` | `long` | Optional `flags2.23` |  |
| `share_theme` | [`ShareTheme`](../../type/ShareTheme/README.md) | Optional `flags2.25` |  |

## Type

[`ChatFull`](../../type/ChatFull/README.md)

Other constructors of this type : [`chatFull`](../../constructor/chatFull/README.md) , [`communityFull`](../../constructor/communityFull/README.md)

## Related

[`channel`](../../constructor/channel/README.md) , [`channelForbidden`](../../constructor/channelForbidden/README.md) , [`channelLocation`](../../constructor/channelLocation/README.md) , [`channelParticipant`](../../constructor/channelParticipant/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`communityFull`](../../constructor/communityFull/README.md) , [`inputChannel`](../../constructor/inputChannel/README.md) , [`peerChannel`](../../constructor/peerChannel/README.md)

## Layer history

* [Layer 232](../../layer/232/README.md) : Changed
* [Layer 229](../../layer/229/README.md) : Changed
* [Layer 226](../../layer/226/README.md) : Changed
* [Layer 213](../../layer/213/README.md) : Changed
* [Layer 206](../../layer/206/README.md) : Changed
* [Layer 200](../../layer/200/README.md) : Changed
* [Layer 198](../../layer/198/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 186](../../layer/186/README.md) : Changed
* [Layer 184](../../layer/184/README.md) : Changed
* [Layer 183](../../layer/183/README.md) : Changed
* [Layer 178](../../layer/178/README.md) : Changed
* [Layer 177](../../layer/177/README.md) : Changed
* [Layer 174](../../layer/174/README.md) : Changed
* [Layer 168](../../layer/168/README.md) : Changed
* [Layer 167](../../layer/167/README.md) : Changed
* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 152](../../layer/152/README.md) : Changed
* [Layer 151](../../layer/151/README.md) : Changed
* [Layer 150](../../layer/150/README.md) : Changed
* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 140](../../layer/140/README.md) : Changed
* [Layer 136](../../layer/136/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 134](../../layer/134/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 132](../../layer/132/README.md) : Changed
* [Layer 125](../../layer/125/README.md) : Changed
* [Layer 124](../../layer/124/README.md) : Changed
* [Layer 123](../../layer/123/README.md) : Changed
* [Layer 122](../../layer/122/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Changed
* [Layer 117](../../layer/117/README.md) : Changed
* [Layer 111](../../layer/111/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Changed
* [Layer 104](../../layer/104/README.md) : Changed
* [Layer 102](../../layer/102/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Changed
* [Layer 99](../../layer/99/README.md) : Changed
* [Layer 91](../../layer/91/README.md) : Changed
* [Layer 72](../../layer/72/README.md) : Changed
* [Layer 71](../../layer/71/README.md) : Changed
* [Layer 68](../../layer/68/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 49](../../layer/49/README.md) : Changed
* [Layer 41](../../layer/41/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
