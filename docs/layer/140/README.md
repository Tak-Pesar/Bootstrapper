[Overview](../../README.md) / [Layers](../../layers.md) / Layer 140

# Layer 140

Compared with layer 139

* Date : 2022-04-07
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/84cd5b927885e2a996a49b6c88016dbe670c3e3a/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 139](../../layer/139/README.md)
* Next : [Layer 141](../../layer/141/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/140/](https://tl.liveproto.dev/layer/140/)

## Methods `+15 ~1`

### Added 15

```diff
+ account.getSavedRingtones#e1902288 hash:long = account.SavedRingtones;
+ account.saveRingtone#3dea5b03 id:InputDocument unsave:Bool = account.SavedRingtone;
+ account.uploadRingtone#831a83a2 file:InputFile file_name:string mime_type:string = Document;
+ bots.getBotMenuButton#9c60eb28 user_id:InputUser = BotMenuButton;
+ bots.setBotBroadcastDefaultAdminRights#788464e1 admin_rights:ChatAdminRights = Bool;
+ bots.setBotGroupDefaultAdminRights#925ec9ea admin_rights:ChatAdminRights = Bool;
+ bots.setBotMenuButton#4504d54f user_id:InputUser button:BotMenuButton = Bool;
+ messages.getAttachMenuBot#77216192 bot:InputUser = AttachMenuBotsBot;
+ messages.getAttachMenuBots#16fcc2cb hash:long = AttachMenuBots;
+ messages.prolongWebView#d22ad148 flags:# silent:flags.5?true peer:InputPeer bot:InputUser query_id:long reply_to_msg_id:flags.0?int = Bool;
+ messages.requestSimpleWebView#6abb2f73 flags:# bot:InputUser url:string theme_params:flags.0?DataJSON = SimpleWebViewResult;
+ messages.requestWebView#fa04dff flags:# from_bot_menu:flags.4?true silent:flags.5?true peer:InputPeer bot:InputUser url:flags.1?string start_param:flags.3?string theme_params:flags.2?DataJSON reply_to_msg_id:flags.0?int = WebViewResult;
+ messages.sendWebViewData#dc0242c8 bot:InputUser random_id:long button_text:string data:string = Updates;
+ messages.sendWebViewResultMessage#a4314f5 bot_query_id:string result:InputBotInlineResult = WebViewMessageSent;
+ messages.toggleBotInAttachMenu#1aee33af bot:InputUser enabled:Bool = Bool;
```

[`account.getSavedRingtones`](../../method/account.getSavedRingtones/README.md) , [`account.saveRingtone`](../../method/account.saveRingtone/README.md) , [`account.uploadRingtone`](../../method/account.uploadRingtone/README.md) , [`bots.getBotMenuButton`](../../method/bots.getBotMenuButton/README.md) , [`bots.setBotBroadcastDefaultAdminRights`](../../method/bots.setBotBroadcastDefaultAdminRights/README.md) , [`bots.setBotGroupDefaultAdminRights`](../../method/bots.setBotGroupDefaultAdminRights/README.md) , [`bots.setBotMenuButton`](../../method/bots.setBotMenuButton/README.md) , [`messages.getAttachMenuBot`](../../method/messages.getAttachMenuBot/README.md) , [`messages.getAttachMenuBots`](../../method/messages.getAttachMenuBots/README.md) , [`messages.prolongWebView`](../../method/messages.prolongWebView/README.md) , [`messages.requestSimpleWebView`](../../method/messages.requestSimpleWebView/README.md) , [`messages.requestWebView`](../../method/messages.requestWebView/README.md) , [`messages.sendWebViewData`](../../method/messages.sendWebViewData/README.md) , [`messages.sendWebViewResultMessage`](../../method/messages.sendWebViewResultMessage/README.md) , [`messages.toggleBotInAttachMenu`](../../method/messages.toggleBotInAttachMenu/README.md)

### Changed 1

```diff
- channels.deleteHistory#af369d42 channel:InputChannel max_id:int = Bool;
+ channels.deleteHistory#9baa9647 flags:# for_everyone:flags.0?true channel:InputChannel max_id:int = Updates;
```

[`channels.deleteHistory`](../../method/channels.deleteHistory/README.md)

## Constructors `+28 ~7`

### Added 28

```diff
+ account.savedRingtone#b7263f6d = account.SavedRingtone;
+ account.savedRingtoneConverted#1f307eb7 document:Document = account.SavedRingtone;
+ account.savedRingtones#c1e92cc5 hash:long ringtones:Vector<Document> = account.SavedRingtones;
+ account.savedRingtonesNotModified#fbf6e8b1 = account.SavedRingtones;
+ attachMenuBot#e93cb772 flags:# inactive:flags.0?true bot_id:long short_name:string icons:Vector<AttachMenuBotIcon> = AttachMenuBot;
+ attachMenuBotIcon#b2a7386b flags:# name:string icon:Document colors:flags.0?Vector<AttachMenuBotIconColor> = AttachMenuBotIcon;
+ attachMenuBotIconColor#4576f3f0 name:string color:int = AttachMenuBotIconColor;
+ attachMenuBots#3c4301c0 hash:long bots:Vector<AttachMenuBot> users:Vector<User> = AttachMenuBots;
+ attachMenuBotsBot#93bf667f bot:AttachMenuBot users:Vector<User> = AttachMenuBotsBot;
+ attachMenuBotsNotModified#f1d88a5c = AttachMenuBots;
+ botMenuButton#c7b57ce6 text:string url:string = BotMenuButton;
+ botMenuButtonCommands#4258c205 = BotMenuButton;
+ botMenuButtonDefault#7533a588 = BotMenuButton;
+ keyboardButtonSimpleWebView#a0c0505c text:string url:string = KeyboardButton;
+ keyboardButtonWebView#13767230 text:string url:string = KeyboardButton;
+ messageActionWebViewDataSent#b4c38cb5 text:string = MessageAction;
+ messageActionWebViewDataSentMe#47dd8079 text:string data:string = MessageAction;
+ notificationSoundDefault#97e8bebe = NotificationSound;
+ notificationSoundLocal#830b9ae4 title:string data:string = NotificationSound;
+ notificationSoundNone#6f0c34df = NotificationSound;
+ notificationSoundRingtone#ff6c8049 id:long = NotificationSound;
+ simpleWebViewResultUrl#882f76bb url:string = SimpleWebViewResult;
+ updateAttachMenuBots#17b7a20b = Update;
+ updateBotMenuButton#14b85813 bot_id:long button:BotMenuButton = Update;
+ updateSavedRingtones#74d8be99 = Update;
+ updateWebViewResultSent#1592b79d query_id:long = Update;
+ webViewMessageSent#c94511c flags:# msg_id:flags.0?InputBotInlineMessageID = WebViewMessageSent;
+ webViewResultUrl#c14557c query_id:long url:string = WebViewResult;
```

[`account.savedRingtone`](../../constructor/account.savedRingtone/README.md) , [`account.savedRingtoneConverted`](../../constructor/account.savedRingtoneConverted/README.md) , [`account.savedRingtones`](../../constructor/account.savedRingtones/README.md) , [`account.savedRingtonesNotModified`](../../constructor/account.savedRingtonesNotModified/README.md) , [`attachMenuBot`](../../constructor/attachMenuBot/README.md) , [`attachMenuBotIcon`](../../constructor/attachMenuBotIcon/README.md) , [`attachMenuBotIconColor`](../../constructor/attachMenuBotIconColor/README.md) , [`attachMenuBots`](../../constructor/attachMenuBots/README.md) , [`attachMenuBotsBot`](../../constructor/attachMenuBotsBot/README.md) , [`attachMenuBotsNotModified`](../../constructor/attachMenuBotsNotModified/README.md) , [`botMenuButton`](../../constructor/botMenuButton/README.md) , [`botMenuButtonCommands`](../../constructor/botMenuButtonCommands/README.md) , [`botMenuButtonDefault`](../../constructor/botMenuButtonDefault/README.md) , [`messageActionWebViewDataSent`](../../constructor/messageActionWebViewDataSent/README.md) , [`messageActionWebViewDataSentMe`](../../constructor/messageActionWebViewDataSentMe/README.md) , [`notificationSoundDefault`](../../constructor/notificationSoundDefault/README.md) , [`notificationSoundLocal`](../../constructor/notificationSoundLocal/README.md) , [`notificationSoundNone`](../../constructor/notificationSoundNone/README.md) , [`notificationSoundRingtone`](../../constructor/notificationSoundRingtone/README.md) , [`updateAttachMenuBots`](../../constructor/updateAttachMenuBots/README.md) , [`updateBotMenuButton`](../../constructor/updateBotMenuButton/README.md) , [`updateSavedRingtones`](../../constructor/updateSavedRingtones/README.md) , [`updateWebViewResultSent`](../../constructor/updateWebViewResultSent/README.md) , [`webViewMessageSent`](../../constructor/webViewMessageSent/README.md) , [`webViewResultUrl`](../../constructor/webViewResultUrl/README.md)

### Changed 7

```diff
- botInfo#1b74b335 user_id:long description:string commands:Vector<BotCommand> = BotInfo;
+ botInfo#e4169b5d user_id:long description:string commands:Vector<BotCommand> menu_button:BotMenuButton = BotInfo;
- channelFull#e13c3d20 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true id:long about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?long migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?long location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer theme_emoticon:flags.27?string requests_pending:flags.28?int recent_requesters:flags.28?Vector<long> default_send_as:flags.29?Peer available_reactions:flags.30?Vector<string> = ChatFull;
+ channelFull#ea68a619 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true flags2:# can_delete_channel:flags2.0?true id:long about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?long migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?long location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer theme_emoticon:flags.27?string requests_pending:flags.28?int recent_requesters:flags.28?Vector<long> default_send_as:flags.29?Peer available_reactions:flags.30?Vector<string> = ChatFull;
- chat#41cbf256 flags:# creator:flags.0?true kicked:flags.1?true left:flags.2?true deactivated:flags.5?true call_active:flags.23?true call_not_empty:flags.24?true noforwards:flags.25?true id:long title:string photo:ChatPhoto participants_count:int date:int version:int migrated_to:flags.6?InputChannel admin_rights:flags.14?ChatAdminRights default_banned_rights:flags.18?ChatBannedRights = Chat;
+ chat#41cbf256 flags:# creator:flags.0?true left:flags.2?true deactivated:flags.5?true call_active:flags.23?true call_not_empty:flags.24?true noforwards:flags.25?true id:long title:string photo:ChatPhoto participants_count:int date:int version:int migrated_to:flags.6?InputChannel admin_rights:flags.14?ChatAdminRights default_banned_rights:flags.18?ChatBannedRights = Chat;
- inputPeerNotifySettings#9c3d198e flags:# show_previews:flags.0?Bool silent:flags.1?Bool mute_until:flags.2?int sound:flags.3?string = InputPeerNotifySettings;
+ inputPeerNotifySettings#df1f002b flags:# show_previews:flags.0?Bool silent:flags.1?Bool mute_until:flags.2?int sound:flags.3?NotificationSound = InputPeerNotifySettings;
- peerNotifySettings#af509d20 flags:# show_previews:flags.0?Bool silent:flags.1?Bool mute_until:flags.2?int sound:flags.3?string = PeerNotifySettings;
+ peerNotifySettings#a83b0426 flags:# show_previews:flags.0?Bool silent:flags.1?Bool mute_until:flags.2?int ios_sound:flags.3?NotificationSound android_sound:flags.4?NotificationSound other_sound:flags.5?NotificationSound = PeerNotifySettings;
- user#3ff6ecb0 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true support:flags.23?true scam:flags.24?true apply_min_photo:flags.25?true fake:flags.26?true id:long access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?Vector<RestrictionReason> bot_inline_placeholder:flags.19?string lang_code:flags.22?string = User;
+ user#3ff6ecb0 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true support:flags.23?true scam:flags.24?true apply_min_photo:flags.25?true fake:flags.26?true bot_attach_menu:flags.27?true id:long access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?Vector<RestrictionReason> bot_inline_placeholder:flags.19?string lang_code:flags.22?string = User;
- userFull#cf366521 flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true id:long about:flags.1?string settings:PeerSettings profile_photo:flags.2?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string = UserFull;
+ userFull#8c72ea81 flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true id:long about:flags.1?string settings:PeerSettings profile_photo:flags.2?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights = UserFull;
```

[`botInfo`](../../constructor/botInfo/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`chat`](../../constructor/chat/README.md) , [`inputPeerNotifySettings`](../../constructor/inputPeerNotifySettings/README.md) , [`peerNotifySettings`](../../constructor/peerNotifySettings/README.md) , [`user`](../../constructor/user/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Types `+12`

### Added 12

`SimpleWebViewResult`

[`account.SavedRingtone`](../../type/account.SavedRingtone/README.md) , [`account.SavedRingtones`](../../type/account.SavedRingtones/README.md) , [`AttachMenuBot`](../../type/AttachMenuBot/README.md) , [`AttachMenuBotIcon`](../../type/AttachMenuBotIcon/README.md) , [`AttachMenuBotIconColor`](../../type/AttachMenuBotIconColor/README.md) , [`AttachMenuBots`](../../type/AttachMenuBots/README.md) , [`AttachMenuBotsBot`](../../type/AttachMenuBotsBot/README.md) , [`BotMenuButton`](../../type/BotMenuButton/README.md) , [`NotificationSound`](../../type/NotificationSound/README.md) , [`WebViewMessageSent`](../../type/WebViewMessageSent/README.md) , [`WebViewResult`](../../type/WebViewResult/README.md)
