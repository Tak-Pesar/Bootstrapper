[Overview](../../README.md) / [Layers](../../layers.md) / Layer 226

# Layer 226

Compared with layer 225

* Date : 2026-06-09
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/5c5bacaf419ecf16c57d20517bd2231d17f8f8af/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 225](../../layer/225/README.md)
* Next : [Layer 227](../../layer/227/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/226/](https://tl.liveproto.dev/layer/226/)

## Methods `+6 ~3`

### Added 6

```diff
+ account.confirmBotConnection#67ed1f68 bot_id:InputUser = Bool;
+ account.deleteWebBrowserSettingsExceptions#86a0765d = account.WebBrowserSettings;
+ account.getWebBrowserSettings#56655768 hash:long = account.WebBrowserSettings;
+ account.toggleWebBrowserSettingsException#2d0a0571 flags:# delete:flags.1?true open_external_browser:flags.0?Bool url:string = Bool;
+ account.updateWebBrowserSettings#9adf82fe flags:# open_external_browser:flags.0?true display_close_button:flags.1?true = account.WebBrowserSettings;
+ bots.setJoinChatResults#e71a4810 query_id:long result:JoinChatBotResult = Bool;
```

[`account.confirmBotConnection`](../../method/account.confirmBotConnection/README.md) , [`account.deleteWebBrowserSettingsExceptions`](../../method/account.deleteWebBrowserSettingsExceptions/README.md) , [`account.getWebBrowserSettings`](../../method/account.getWebBrowserSettings/README.md) , [`account.toggleWebBrowserSettingsException`](../../method/account.toggleWebBrowserSettingsException/README.md) , [`account.updateWebBrowserSettings`](../../method/account.updateWebBrowserSettings/README.md) , [`bots.setJoinChatResults`](../../method/bots.setJoinChatResults/README.md)

### Changed 3

```diff
- channels.joinChannel#24b524c5 channel:InputChannel = Updates;
+ channels.joinChannel#7f6a1e22 channel:InputChannel = messages.ChatInviteJoinResult;
- channels.toggleJoinRequest#4c2985b6 channel:InputChannel enabled:Bool = Updates;
+ channels.toggleJoinRequest#ecc2618 flags:# apply_to_invites:flags.1?true channel:InputChannel enabled:Bool guard_bot:flags.0?InputUser = Updates;
- messages.importChatInvite#6c50051c hash:string = Updates;
+ messages.importChatInvite#de91436e hash:string = messages.ChatInviteJoinResult;
```

[`channels.joinChannel`](../../method/channels.joinChannel/README.md) , [`channels.toggleJoinRequest`](../../method/channels.toggleJoinRequest/README.md) , [`messages.importChatInvite`](../../method/messages.importChatInvite/README.md)

## Constructors `+13 ~4`

### Added 13

```diff
+ account.webBrowserSettings#79eb8cb3 flags:# open_external_browser:flags.0?true display_close_button:flags.1?true external_exceptions:Vector<WebDomainException> inapp_exceptions:Vector<WebDomainException> hash:long = account.WebBrowserSettings;
+ account.webBrowserSettingsNotModified#c31c8f4e = account.WebBrowserSettings;
+ joinChatBotResultApproved#ae152a69 = JoinChatBotResult;
+ joinChatBotResultDeclined#efa0194 = JoinChatBotResult;
+ joinChatBotResultQueued#98a3a840 = JoinChatBotResult;
+ joinChatBotResultWebView#d6e3b813 url:string = JoinChatBotResult;
+ messages.chatInviteJoinResultOk#445663a7 updates:Updates = messages.ChatInviteJoinResult;
+ messages.chatInviteJoinResultWebView#774bbdf4 bot_id:long url:string query_id:long users:Vector<User> = messages.ChatInviteJoinResult;
+ updateJoinChatWebViewDecision#bdac7e70 peer:Peer query_id:long result:JoinChatBotResult = Update;
+ updateNewBotConnection#b22083a6 flags:# confirmed:flags.0?true bot_id:long date:flags.1?int device:flags.1?string location:flags.1?string = Update;
+ updateWebBrowserException#140502d1 flags:# delete:flags.1?true open_external_browser:flags.0?Bool exception:WebDomainException = Update;
+ updateWebBrowserSettings#c39a2ade flags:# open_external_browser:flags.0?true display_close_button:flags.1?true = Update;
+ webDomainException#933ca597 flags:# domain:string url:string title:string favicon:flags.0?long = WebDomainException;
```

[`account.webBrowserSettings`](../../constructor/account.webBrowserSettings/README.md) , [`account.webBrowserSettingsNotModified`](../../constructor/account.webBrowserSettingsNotModified/README.md) , [`joinChatBotResultApproved`](../../constructor/joinChatBotResultApproved/README.md) , [`joinChatBotResultDeclined`](../../constructor/joinChatBotResultDeclined/README.md) , [`joinChatBotResultQueued`](../../constructor/joinChatBotResultQueued/README.md) , [`joinChatBotResultWebView`](../../constructor/joinChatBotResultWebView/README.md) , [`messages.chatInviteJoinResultOk`](../../constructor/messages.chatInviteJoinResultOk/README.md) , [`messages.chatInviteJoinResultWebView`](../../constructor/messages.chatInviteJoinResultWebView/README.md) , [`updateJoinChatWebViewDecision`](../../constructor/updateJoinChatWebViewDecision/README.md) , [`updateNewBotConnection`](../../constructor/updateNewBotConnection/README.md) , [`updateWebBrowserException`](../../constructor/updateWebBrowserException/README.md) , [`updateWebBrowserSettings`](../../constructor/updateWebBrowserSettings/README.md) , [`webDomainException`](../../constructor/webDomainException/README.md)

### Changed 4

```diff
- channelFull#e4e0b29d flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true flags2:# can_delete_channel:flags2.0?true antispam:flags2.1?true participants_hidden:flags2.2?true translations_disabled:flags2.3?true stories_pinned_available:flags2.5?true view_forum_as_messages:flags2.6?true restricted_sponsored:flags2.11?true can_view_revenue:flags2.12?true paid_media_allowed:flags2.14?true can_view_stars_revenue:flags2.15?true paid_reactions_available:flags2.16?true stargifts_available:flags2.19?true paid_messages_available:flags2.20?true id:long about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?long migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?long location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer theme_emoticon:flags.27?string requests_pending:flags.28?int recent_requesters:flags.28?Vector<long> default_send_as:flags.29?Peer available_reactions:flags.30?ChatReactions reactions_limit:flags2.13?int stories:flags2.4?PeerStories wallpaper:flags2.7?WallPaper boosts_applied:flags2.8?int boosts_unrestrict:flags2.9?int emojiset:flags2.10?StickerSet bot_verification:flags2.17?BotVerification stargifts_count:flags2.18?int send_paid_messages_stars:flags2.21?long main_tab:flags2.22?ProfileTab = ChatFull;
+ channelFull#a04e8d3a flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true flags2:# can_delete_channel:flags2.0?true antispam:flags2.1?true participants_hidden:flags2.2?true translations_disabled:flags2.3?true stories_pinned_available:flags2.5?true view_forum_as_messages:flags2.6?true restricted_sponsored:flags2.11?true can_view_revenue:flags2.12?true paid_media_allowed:flags2.14?true can_view_stars_revenue:flags2.15?true paid_reactions_available:flags2.16?true stargifts_available:flags2.19?true paid_messages_available:flags2.20?true id:long about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?long migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?long location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer theme_emoticon:flags.27?string requests_pending:flags.28?int recent_requesters:flags.28?Vector<long> default_send_as:flags.29?Peer available_reactions:flags.30?ChatReactions reactions_limit:flags2.13?int stories:flags2.4?PeerStories wallpaper:flags2.7?WallPaper boosts_applied:flags2.8?int boosts_unrestrict:flags2.9?int emojiset:flags2.10?StickerSet bot_verification:flags2.17?BotVerification stargifts_count:flags2.18?int send_paid_messages_stars:flags2.21?long main_tab:flags2.22?ProfileTab guard_bot_id:flags2.23?long = ChatFull;
- connectedBot#cd64636c flags:# bot_id:long recipients:BusinessBotRecipients rights:BusinessBotRights = ConnectedBot;
+ connectedBot#33ed001 flags:# bot_id:long recipients:BusinessBotRecipients rights:BusinessBotRights device:flags.0?string date:flags.1?int location:flags.2?string = ConnectedBot;
- updateBotChatInviteRequester#11dfa986 peer:Peer date:int user_id:long about:string invite:ExportedChatInvite qts:int = Update;
+ updateBotChatInviteRequester#7cb34d79 flags:# peer:Peer date:int user_id:long about:string invite:ExportedChatInvite qts:int query_id:flags.0?long = Update;
- user#31774388 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true support:flags.23?true scam:flags.24?true apply_min_photo:flags.25?true fake:flags.26?true bot_attach_menu:flags.27?true premium:flags.28?true attach_menu_enabled:flags.29?true flags2:# bot_can_edit:flags2.1?true close_friend:flags2.2?true stories_hidden:flags2.3?true stories_unavailable:flags2.4?true contact_require_premium:flags2.10?true bot_business:flags2.11?true bot_has_main_app:flags2.13?true bot_forum_view:flags2.16?true bot_forum_can_manage_topics:flags2.17?true bot_can_manage_bots:flags2.18?true bot_guestchat:flags2.19?true id:long access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?Vector<RestrictionReason> bot_inline_placeholder:flags.19?string lang_code:flags.22?string emoji_status:flags.30?EmojiStatus usernames:flags2.0?Vector<Username> stories_max_id:flags2.5?RecentStory color:flags2.8?PeerColor profile_color:flags2.9?PeerColor bot_active_users:flags2.12?int bot_verification_icon:flags2.14?long send_paid_messages_stars:flags2.15?long = User;
+ user#31774388 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true support:flags.23?true scam:flags.24?true apply_min_photo:flags.25?true fake:flags.26?true bot_attach_menu:flags.27?true premium:flags.28?true attach_menu_enabled:flags.29?true flags2:# bot_can_edit:flags2.1?true close_friend:flags2.2?true stories_hidden:flags2.3?true stories_unavailable:flags2.4?true contact_require_premium:flags2.10?true bot_business:flags2.11?true bot_has_main_app:flags2.13?true bot_forum_view:flags2.16?true bot_forum_can_manage_topics:flags2.17?true bot_can_manage_bots:flags2.18?true bot_guestchat:flags2.19?true bot_guard:flags2.20?true id:long access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?Vector<RestrictionReason> bot_inline_placeholder:flags.19?string lang_code:flags.22?string emoji_status:flags.30?EmojiStatus usernames:flags2.0?Vector<Username> stories_max_id:flags2.5?RecentStory color:flags2.8?PeerColor profile_color:flags2.9?PeerColor bot_active_users:flags2.12?int bot_verification_icon:flags2.14?long send_paid_messages_stars:flags2.15?long = User;
```

[`channelFull`](../../constructor/channelFull/README.md) , [`connectedBot`](../../constructor/connectedBot/README.md) , [`updateBotChatInviteRequester`](../../constructor/updateBotChatInviteRequester/README.md) , [`user`](../../constructor/user/README.md)

## Types `+4`

### Added 4

[`account.WebBrowserSettings`](../../type/account.WebBrowserSettings/README.md) , [`JoinChatBotResult`](../../type/JoinChatBotResult/README.md) , [`messages.ChatInviteJoinResult`](../../type/messages.ChatInviteJoinResult/README.md) , [`WebDomainException`](../../type/WebDomainException/README.md)
