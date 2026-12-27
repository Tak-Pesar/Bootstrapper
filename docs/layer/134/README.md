[Overview](../../README.md) / [Layers](../../layers.md) / Layer 134

# Layer 134

Compared with layer 133

* Date : 2021-10-29
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/f839c7f2bb3ad627be437ed067ca5d3bafc9457e/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 133](../../layer/133/README.md)
* Next : [Layer 135](../../layer/135/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/134/](https://tl.liveproto.dev/layer/134/)

## Methods `+3 ~8 -1`

### Added 3

```diff
+ messages.getSearchResultsCalendar#49f0bde9 peer:InputPeer filter:MessagesFilter offset_id:int offset_date:int = messages.SearchResultsCalendar;
+ messages.getSearchResultsPositions#6e9583a3 peer:InputPeer filter:MessagesFilter offset_id:int limit:int = messages.SearchResultsPositions;
+ messages.hideChatJoinRequest#7fe7e815 flags:# approved:flags.0?true peer:InputPeer user_id:InputUser = Updates;
```

[`messages.getSearchResultsCalendar`](../../method/messages.getSearchResultsCalendar/README.md) , [`messages.getSearchResultsPositions`](../../method/messages.getSearchResultsPositions/README.md) , [`messages.hideChatJoinRequest`](../../method/messages.hideChatJoinRequest/README.md)

### Changed 8

```diff
- account.createTheme#8432c21f flags:# slug:string title:string document:flags.2?InputDocument settings:flags.3?InputThemeSettings = Theme;
+ account.createTheme#652e4400 flags:# slug:string title:string document:flags.2?InputDocument settings:flags.3?Vector<InputThemeSettings> = Theme;
- account.getChatThemes#d6d71d7b hash:int = account.ChatThemes;
+ account.getChatThemes#d638de89 hash:long = account.Themes;
- account.installTheme#7ae43737 flags:# dark:flags.0?true format:flags.1?string theme:flags.1?InputTheme = Bool;
+ account.installTheme#c727bb3b flags:# dark:flags.0?true theme:flags.1?InputTheme format:flags.2?string base_theme:flags.3?BaseTheme = Bool;
- account.updateTheme#5cb367d5 flags:# format:string theme:InputTheme slug:flags.0?string title:flags.1?string document:flags.2?InputDocument settings:flags.3?InputThemeSettings = Theme;
+ account.updateTheme#2bf40ccc flags:# format:string theme:InputTheme slug:flags.0?string title:flags.1?string document:flags.2?InputDocument settings:flags.3?Vector<InputThemeSettings> = Theme;
- messages.deleteHistory#1c015b09 flags:# just_clear:flags.0?true revoke:flags.1?true peer:InputPeer max_id:int = messages.AffectedHistory;
+ messages.deleteHistory#b08f922a flags:# just_clear:flags.0?true revoke:flags.1?true peer:InputPeer max_id:int min_date:flags.2?int max_date:flags.3?int = messages.AffectedHistory;
- messages.editExportedChatInvite#2e4ffbe flags:# revoked:flags.2?true peer:InputPeer link:string expire_date:flags.0?int usage_limit:flags.1?int = messages.ExportedChatInvite;
+ messages.editExportedChatInvite#bdca2f75 flags:# revoked:flags.2?true peer:InputPeer link:string expire_date:flags.0?int usage_limit:flags.1?int request_needed:flags.3?Bool title:flags.4?string = messages.ExportedChatInvite;
- messages.exportChatInvite#14b9bcd7 flags:# legacy_revoke_permanent:flags.2?true peer:InputPeer expire_date:flags.0?int usage_limit:flags.1?int = ExportedChatInvite;
+ messages.exportChatInvite#a02ce5d5 flags:# legacy_revoke_permanent:flags.2?true request_needed:flags.3?true peer:InputPeer expire_date:flags.0?int usage_limit:flags.1?int title:flags.4?string = ExportedChatInvite;
- messages.getChatInviteImporters#26fb7289 peer:InputPeer link:string offset_date:int offset_user:InputUser limit:int = messages.ChatInviteImporters;
+ messages.getChatInviteImporters#df04dd4e flags:# requested:flags.0?true peer:InputPeer link:flags.1?string q:flags.2?string offset_date:int offset_user:InputUser limit:int = messages.ChatInviteImporters;
```

[`account.createTheme`](../../method/account.createTheme/README.md) , [`account.getChatThemes`](../../method/account.getChatThemes/README.md) , [`account.installTheme`](../../method/account.installTheme/README.md) , [`account.updateTheme`](../../method/account.updateTheme/README.md) , [`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.editExportedChatInvite`](../../method/messages.editExportedChatInvite/README.md) , [`messages.exportChatInvite`](../../method/messages.exportChatInvite/README.md) , [`messages.getChatInviteImporters`](../../method/messages.getChatInviteImporters/README.md)

### Removed 1

```diff
- messages.getStatsURL#812c2ae6 flags:# dark:flags.0?true peer:InputPeer params:string = StatsURL;
```

## Constructors `+8 ~8 -3`

### Added 8

```diff
+ channelAdminLogEventActionParticipantJoinByRequest#afb6144a invite:ExportedChatInvite approved_by:long = ChannelAdminLogEventAction;
+ messageActionChatJoinedByRequest#ebbca3cb = MessageAction;
+ messages.searchResultsCalendar#147ee23c flags:# inexact:flags.0?true count:int min_date:int min_msg_id:int offset_id_offset:flags.1?int periods:Vector<SearchResultsCalendarPeriod> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.SearchResultsCalendar;
+ messages.searchResultsPositions#53b22baf count:int positions:Vector<SearchResultsPosition> = messages.SearchResultsPositions;
+ searchResultPosition#7f648b67 msg_id:int date:int offset:int = SearchResultsPosition;
+ searchResultsCalendarPeriod#c9b0539f date:int min_msg_id:int max_msg_id:int count:int = SearchResultsCalendarPeriod;
+ updateBotChatInviteRequester#11dfa986 peer:Peer date:int user_id:long about:string invite:ExportedChatInvite qts:int = Update;
+ updatePendingJoinRequests#7063c3db peer:Peer requests_pending:int recent_requesters:Vector<long> = Update;
```

[`channelAdminLogEventActionParticipantJoinByRequest`](../../constructor/channelAdminLogEventActionParticipantJoinByRequest/README.md) , [`messageActionChatJoinedByRequest`](../../constructor/messageActionChatJoinedByRequest/README.md) , [`messages.searchResultsCalendar`](../../constructor/messages.searchResultsCalendar/README.md) , [`messages.searchResultsPositions`](../../constructor/messages.searchResultsPositions/README.md) , [`searchResultPosition`](../../constructor/searchResultPosition/README.md) , [`searchResultsCalendarPeriod`](../../constructor/searchResultsCalendarPeriod/README.md) , [`updateBotChatInviteRequester`](../../constructor/updateBotChatInviteRequester/README.md) , [`updatePendingJoinRequests`](../../constructor/updatePendingJoinRequests/README.md)

### Changed 8

```diff
- channelFull#e9b27a17 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true id:long about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?long migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?long location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer theme_emoticon:flags.27?string = ChatFull;
+ channelFull#59cff963 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true id:long about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?long migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?long location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer theme_emoticon:flags.27?string requests_pending:flags.28?int recent_requesters:flags.28?Vector<long> = ChatFull;
- channelParticipantSelf#28a8bc67 user_id:long inviter_id:long date:int = ChannelParticipant;
+ channelParticipantSelf#35a8bfa7 flags:# via_invite:flags.0?true user_id:long inviter_id:long date:int = ChannelParticipant;
- chatFull#4dbdc099 flags:# can_set_username:flags.7?true has_scheduled:flags.8?true id:long about:string participants:ChatParticipants chat_photo:flags.2?Photo notify_settings:PeerNotifySettings exported_invite:flags.13?ExportedChatInvite bot_info:flags.3?Vector<BotInfo> pinned_msg_id:flags.6?int folder_id:flags.11?int call:flags.12?InputGroupCall ttl_period:flags.14?int groupcall_default_join_as:flags.15?Peer theme_emoticon:flags.16?string = ChatFull;
+ chatFull#46a6ffb4 flags:# can_set_username:flags.7?true has_scheduled:flags.8?true id:long about:string participants:ChatParticipants chat_photo:flags.2?Photo notify_settings:PeerNotifySettings exported_invite:flags.13?ExportedChatInvite bot_info:flags.3?Vector<BotInfo> pinned_msg_id:flags.6?int folder_id:flags.11?int call:flags.12?InputGroupCall ttl_period:flags.14?int groupcall_default_join_as:flags.15?Peer theme_emoticon:flags.16?string requests_pending:flags.17?int recent_requesters:flags.17?Vector<long> = ChatFull;
- chatInvite#dfc2f58e flags:# channel:flags.0?true broadcast:flags.1?true public:flags.2?true megagroup:flags.3?true title:string photo:Photo participants_count:int participants:flags.4?Vector<User> = ChatInvite;
+ chatInvite#300c44c1 flags:# channel:flags.0?true broadcast:flags.1?true public:flags.2?true megagroup:flags.3?true request_needed:flags.6?true title:string about:flags.5?string photo:Photo participants_count:int participants:flags.4?Vector<User> = ChatInvite;
- chatInviteExported#b18105e8 flags:# revoked:flags.0?true permanent:flags.5?true link:string admin_id:long date:int start_date:flags.4?int expire_date:flags.1?int usage_limit:flags.2?int usage:flags.3?int = ExportedChatInvite;
+ chatInviteExported#ab4a819 flags:# revoked:flags.0?true permanent:flags.5?true request_needed:flags.6?true link:string admin_id:long date:int start_date:flags.4?int expire_date:flags.1?int usage_limit:flags.2?int usage:flags.3?int requested:flags.7?int title:flags.8?string = ExportedChatInvite;
- chatInviteImporter#b5cd5f4 user_id:long date:int = ChatInviteImporter;
+ chatInviteImporter#8c5adfd9 flags:# requested:flags.0?true user_id:long date:int about:flags.2?string approved_by:flags.1?long = ChatInviteImporter;
- sponsoredMessage#2a3c381f flags:# random_id:bytes from_id:Peer start_param:flags.0?string message:string entities:flags.1?Vector<MessageEntity> = SponsoredMessage;
+ sponsoredMessage#d151e19a flags:# random_id:bytes from_id:Peer channel_post:flags.2?int start_param:flags.0?string message:string entities:flags.1?Vector<MessageEntity> = SponsoredMessage;
- theme#e802b8dc flags:# creator:flags.0?true default:flags.1?true for_chat:flags.5?true id:long access_hash:long slug:string title:string document:flags.2?Document settings:flags.3?ThemeSettings installs_count:flags.4?int = Theme;
+ theme#a00e67d6 flags:# creator:flags.0?true default:flags.1?true for_chat:flags.5?true id:long access_hash:long slug:string title:string document:flags.2?Document settings:flags.3?Vector<ThemeSettings> emoticon:flags.6?string installs_count:flags.4?int = Theme;
```

[`channelFull`](../../constructor/channelFull/README.md) , [`channelParticipantSelf`](../../constructor/channelParticipantSelf/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`chatInvite`](../../constructor/chatInvite/README.md) , [`chatInviteExported`](../../constructor/chatInviteExported/README.md) , [`chatInviteImporter`](../../constructor/chatInviteImporter/README.md) , [`sponsoredMessage`](../../constructor/sponsoredMessage/README.md) , [`theme`](../../constructor/theme/README.md)

### Removed 3

```diff
- account.chatThemes#fe4cbebd hash:int themes:Vector<ChatTheme> = account.ChatThemes;
- account.chatThemesNotModified#e011e1c4 = account.ChatThemes;
- chatTheme#ed0b5c33 emoticon:string theme:Theme dark_theme:Theme = ChatTheme;
```

[`account.chatThemes`](../../constructor/account.chatThemes/README.md) , [`account.chatThemesNotModified`](../../constructor/account.chatThemesNotModified/README.md) , [`chatTheme`](../../constructor/chatTheme/README.md)

## Types `+4 -2`

### Added 4

[`messages.SearchResultsCalendar`](../../type/messages.SearchResultsCalendar/README.md) , [`messages.SearchResultsPositions`](../../type/messages.SearchResultsPositions/README.md) , [`SearchResultsCalendarPeriod`](../../type/SearchResultsCalendarPeriod/README.md) , [`SearchResultsPosition`](../../type/SearchResultsPosition/README.md)

### Removed 2

[`account.ChatThemes`](../../type/account.ChatThemes/README.md) , [`ChatTheme`](../../type/ChatTheme/README.md)
