[Overview](../../README.md) / [Layers](../../layers.md) / Layer 150

# Layer 150

Compared with layer 149

* Date : 2022-12-04
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/a8c230aba3da851fb62a72eda9e6a28ab92d7e9f/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 149](../../layer/149/README.md)
* Next : [Layer 151](../../layer/151/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/150/](https://tl.liveproto.dev/layer/150/)

## Methods `+7 ~3`

### Added 7

```diff
+ auth.importWebTokenAuthorization#2db873a9 api_id:int api_hash:string web_auth_token:string = auth.Authorization;
+ channels.reportAntiSpamFalsePositive#a850a693 channel:InputChannel msg_id:int = Bool;
+ channels.toggleAntiSpam#68f3e4eb channel:InputChannel enabled:Bool = Updates;
+ contacts.exportContactToken#f8654027 = ExportedContactToken;
+ contacts.importContactToken#13005788 token:string = User;
+ messages.getDefaultHistoryTTL#658b7188 = DefaultHistoryTTL;
+ messages.setDefaultHistoryTTL#9eb51445 period:int = Bool;
```

[`auth.importWebTokenAuthorization`](../../method/auth.importWebTokenAuthorization/README.md) , [`channels.reportAntiSpamFalsePositive`](../../method/channels.reportAntiSpamFalsePositive/README.md) , [`channels.toggleAntiSpam`](../../method/channels.toggleAntiSpam/README.md) , [`contacts.exportContactToken`](../../method/contacts.exportContactToken/README.md) , [`contacts.importContactToken`](../../method/contacts.importContactToken/README.md) , [`messages.getDefaultHistoryTTL`](../../method/messages.getDefaultHistoryTTL/README.md) , [`messages.setDefaultHistoryTTL`](../../method/messages.setDefaultHistoryTTL/README.md)

### Changed 3

```diff
- channels.createChannel#3d5fb10f flags:# broadcast:flags.0?true megagroup:flags.1?true for_import:flags.3?true title:string about:string geo_point:flags.2?InputGeoPoint address:flags.2?string = Updates;
+ channels.createChannel#91006707 flags:# broadcast:flags.0?true megagroup:flags.1?true for_import:flags.3?true title:string about:string geo_point:flags.2?InputGeoPoint address:flags.2?string ttl_period:flags.4?int = Updates;
- channels.editForumTopic#6c883e2d flags:# channel:InputChannel topic_id:int title:flags.0?string icon_emoji_id:flags.1?long closed:flags.2?Bool = Updates;
+ channels.editForumTopic#f4dfa185 flags:# channel:InputChannel topic_id:int title:flags.0?string icon_emoji_id:flags.1?long closed:flags.2?Bool hidden:flags.3?Bool = Updates;
- messages.createChat#9cb126e users:Vector<InputUser> title:string = Updates;
+ messages.createChat#34a818 flags:# users:Vector<InputUser> title:string ttl_period:flags.0?int = Updates;
```

[`channels.createChannel`](../../method/channels.createChannel/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md)

## Constructors `+5 ~5`

### Added 5

```diff
+ auth.codeTypeFragmentSms#6ed998c = auth.CodeType;
+ auth.sentCodeTypeFragmentSms#d9565c39 url:string length:int = auth.SentCodeType;
+ channelAdminLogEventActionToggleAntiSpam#64f36dfc new_value:Bool = ChannelAdminLogEventAction;
+ defaultHistoryTTL#43b46b20 period:int = DefaultHistoryTTL;
+ exportedContactToken#41bf109b url:string expires:int = ExportedContactToken;
```

[`auth.codeTypeFragmentSms`](../../constructor/auth.codeTypeFragmentSms/README.md) , [`auth.sentCodeTypeFragmentSms`](../../constructor/auth.sentCodeTypeFragmentSms/README.md) , [`channelAdminLogEventActionToggleAntiSpam`](../../constructor/channelAdminLogEventActionToggleAntiSpam/README.md) , [`defaultHistoryTTL`](../../constructor/defaultHistoryTTL/README.md) , [`exportedContactToken`](../../constructor/exportedContactToken/README.md)

### Changed 5

```diff
- channelFull#f2355507 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true flags2:# can_delete_channel:flags2.0?true id:long about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?long migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?long location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer theme_emoticon:flags.27?string requests_pending:flags.28?int recent_requesters:flags.28?Vector<long> default_send_as:flags.29?Peer available_reactions:flags.30?ChatReactions = ChatFull;
+ channelFull#f2355507 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true flags2:# can_delete_channel:flags2.0?true antispam:flags2.1?true id:long about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?long migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?long location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer theme_emoticon:flags.27?string requests_pending:flags.28?int recent_requesters:flags.28?Vector<long> default_send_as:flags.29?Peer available_reactions:flags.30?ChatReactions = ChatFull;
- dialog#a8edd0f5 flags:# pinned:flags.2?true unread_mark:flags.3?true peer:Peer top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int unread_mentions_count:int unread_reactions_count:int notify_settings:PeerNotifySettings pts:flags.0?int draft:flags.1?DraftMessage folder_id:flags.4?int = Dialog;
+ dialog#d58a08c6 flags:# pinned:flags.2?true unread_mark:flags.3?true peer:Peer top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int unread_mentions_count:int unread_reactions_count:int notify_settings:PeerNotifySettings pts:flags.0?int draft:flags.1?DraftMessage folder_id:flags.4?int ttl_period:flags.5?int = Dialog;
- forumTopic#71701da9 flags:# my:flags.1?true closed:flags.2?true pinned:flags.3?true short:flags.5?true id:int date:int title:string icon_color:int icon_emoji_id:flags.0?long top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int unread_mentions_count:int unread_reactions_count:int from_id:Peer notify_settings:PeerNotifySettings draft:flags.4?DraftMessage = ForumTopic;
+ forumTopic#71701da9 flags:# my:flags.1?true closed:flags.2?true pinned:flags.3?true short:flags.5?true hidden:flags.6?true id:int date:int title:string icon_color:int icon_emoji_id:flags.0?long top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int unread_mentions_count:int unread_reactions_count:int from_id:Peer notify_settings:PeerNotifySettings draft:flags.4?DraftMessage = ForumTopic;
- messageActionSetMessagesTTL#aa1afbfd period:int = MessageAction;
+ messageActionSetMessagesTTL#3c134d7b flags:# period:int auto_setting_from:flags.0?long = MessageAction;
- messageActionTopicEdit#b18a431c flags:# title:flags.0?string icon_emoji_id:flags.1?long closed:flags.2?Bool = MessageAction;
+ messageActionTopicEdit#c0944820 flags:# title:flags.0?string icon_emoji_id:flags.1?long closed:flags.2?Bool hidden:flags.3?Bool = MessageAction;
```

[`channelFull`](../../constructor/channelFull/README.md) , [`dialog`](../../constructor/dialog/README.md) , [`forumTopic`](../../constructor/forumTopic/README.md) , [`messageActionSetMessagesTTL`](../../constructor/messageActionSetMessagesTTL/README.md) , [`messageActionTopicEdit`](../../constructor/messageActionTopicEdit/README.md)

## Types `+2`

### Added 2

[`DefaultHistoryTTL`](../../type/DefaultHistoryTTL/README.md) , [`ExportedContactToken`](../../type/ExportedContactToken/README.md)
