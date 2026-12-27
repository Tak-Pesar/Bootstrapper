[Overview](../../README.md) / [Layers](../../layers.md) / Layer 133

# Layer 133

Compared with layer 132

* Date : 2021-09-17
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/35356a17363b351f149e68b9e2dce939d7a7302a/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 132](../../layer/132/README.md)
* Next : [Layer 134](../../layer/134/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/133/](https://tl.liveproto.dev/layer/133/)

## Methods `+1 ~38`

### Added 1

```diff
+ messages.getMessageReadParticipants#2c6f97b7 peer:InputPeer msg_id:int = Vector<long>;
```

[`messages.getMessageReadParticipants`](../../method/messages.getMessageReadParticipants/README.md)

### Changed 38

```diff
- account.acceptAuthorization#e7027c94 bot_id:int scope:string public_key:string value_hashes:Vector<SecureValueHash> credentials:SecureCredentialsEncrypted = Bool;
+ account.acceptAuthorization#f3ed4c73 bot_id:long scope:string public_key:string value_hashes:Vector<SecureValueHash> credentials:SecureCredentialsEncrypted = Bool;
- account.getAuthorizationForm#b86ba8e1 bot_id:int scope:string public_key:string = account.AuthorizationForm;
+ account.getAuthorizationForm#a929597a bot_id:long scope:string public_key:string = account.AuthorizationForm;
- account.getThemes#285946f8 format:string hash:int = account.Themes;
+ account.getThemes#7206e458 format:string hash:long = account.Themes;
- account.getWallPapers#aabb1763 hash:int = account.WallPapers;
+ account.getWallPapers#7967d36 hash:long = account.WallPapers;
- account.registerDevice#68976c6f flags:# no_muted:flags.0?true token_type:int token:string app_sandbox:Bool secret:bytes other_uids:Vector<int> = Bool;
+ account.registerDevice#ec86017a flags:# no_muted:flags.0?true token_type:int token:string app_sandbox:Bool secret:bytes other_uids:Vector<long> = Bool;
- account.unregisterDevice#3076c4bf token_type:int token:string other_uids:Vector<int> = Bool;
+ account.unregisterDevice#6a0d3206 token_type:int token:string other_uids:Vector<long> = Bool;
- auth.exportLoginToken#b1b41517 api_id:int api_hash:string except_ids:Vector<int> = auth.LoginToken;
+ auth.exportLoginToken#b7e085fe api_id:int api_hash:string except_ids:Vector<long> = auth.LoginToken;
- auth.importAuthorization#e3ef9613 id:int bytes:bytes = auth.Authorization;
+ auth.importAuthorization#a57a7dad id:long bytes:bytes = auth.Authorization;
- channels.getParticipants#123e05e9 channel:InputChannel filter:ChannelParticipantsFilter offset:int limit:int hash:int = channels.ChannelParticipants;
+ channels.getParticipants#77ced9d0 channel:InputChannel filter:ChannelParticipantsFilter offset:int limit:int hash:long = channels.ChannelParticipants;
- contacts.getContactIDs#2caa4a42 hash:int = Vector<int>;
+ contacts.getContactIDs#7adc669d hash:long = Vector<int>;
- contacts.getContacts#c023849f hash:int = contacts.Contacts;
+ contacts.getContacts#5dd69e12 hash:long = contacts.Contacts;
- contacts.getTopPeers#d4982db5 flags:# correspondents:flags.0?true bots_pm:flags.1?true bots_inline:flags.2?true phone_calls:flags.3?true forward_users:flags.4?true forward_chats:flags.5?true groups:flags.10?true channels:flags.15?true offset:int limit:int hash:int = contacts.TopPeers;
+ contacts.getTopPeers#973478b6 flags:# correspondents:flags.0?true bots_pm:flags.1?true bots_inline:flags.2?true phone_calls:flags.3?true forward_users:flags.4?true forward_chats:flags.5?true groups:flags.10?true channels:flags.15?true offset:int limit:int hash:long = contacts.TopPeers;
- messages.addChatUser#f9a0aa09 chat_id:int user_id:InputUser fwd_limit:int = Updates;
+ messages.addChatUser#f24753e3 chat_id:long user_id:InputUser fwd_limit:int = Updates;
- messages.deleteChat#83247d11 chat_id:int = Bool;
+ messages.deleteChat#5bd0ee50 chat_id:long = Bool;
- messages.deleteChatUser#c534459a flags:# revoke_history:flags.0?true chat_id:int user_id:InputUser = Updates;
+ messages.deleteChatUser#a2185cab flags:# revoke_history:flags.0?true chat_id:long user_id:InputUser = Updates;
- messages.editChatAdmin#a9e69f2e chat_id:int user_id:InputUser is_admin:Bool = Bool;
+ messages.editChatAdmin#a85bd1c2 chat_id:long user_id:InputUser is_admin:Bool = Bool;
- messages.editChatPhoto#ca4c79d8 chat_id:int photo:InputChatPhoto = Updates;
+ messages.editChatPhoto#35ddd674 chat_id:long photo:InputChatPhoto = Updates;
- messages.editChatTitle#dc452855 chat_id:int title:string = Updates;
+ messages.editChatTitle#73783ffd chat_id:long title:string = Updates;
- messages.getAllChats#eba80ff0 except_ids:Vector<int> = messages.Chats;
+ messages.getAllChats#875f74be except_ids:Vector<long> = messages.Chats;
- messages.getAllStickers#1c9618b1 hash:int = messages.AllStickers;
+ messages.getAllStickers#b8a0a1a8 hash:long = messages.AllStickers;
- messages.getChats#3c6aa187 id:Vector<int> = messages.Chats;
+ messages.getChats#49e9528f id:Vector<long> = messages.Chats;
- messages.getCommonChats#d0a48c4 user_id:InputUser max_id:int limit:int = messages.Chats;
+ messages.getCommonChats#e40ca104 user_id:InputUser max_id:long limit:int = messages.Chats;
- messages.getDialogs#a0ee3b73 flags:# exclude_pinned:flags.0?true folder_id:flags.1?int offset_date:int offset_id:int offset_peer:InputPeer limit:int hash:int = messages.Dialogs;
+ messages.getDialogs#a0f4cb4f flags:# exclude_pinned:flags.0?true folder_id:flags.1?int offset_date:int offset_id:int offset_peer:InputPeer limit:int hash:long = messages.Dialogs;
- messages.getFavedStickers#21ce0b0e hash:int = messages.FavedStickers;
+ messages.getFavedStickers#4f1aaa9 hash:long = messages.FavedStickers;
- messages.getFeaturedStickers#2dacca4f hash:int = messages.FeaturedStickers;
+ messages.getFeaturedStickers#64780b14 hash:long = messages.FeaturedStickers;
- messages.getFullChat#3b831c66 chat_id:int = messages.ChatFull;
+ messages.getFullChat#aeb00b34 chat_id:long = messages.ChatFull;
- messages.getHistory#dcbb8260 peer:InputPeer offset_id:int offset_date:int add_offset:int limit:int max_id:int min_id:int hash:int = messages.Messages;
+ messages.getHistory#4423e6c5 peer:InputPeer offset_id:int offset_date:int add_offset:int limit:int max_id:int min_id:int hash:long = messages.Messages;
- messages.getMaskStickers#65b8c79f hash:int = messages.AllStickers;
+ messages.getMaskStickers#640f82b8 hash:long = messages.AllStickers;
- messages.getOldFeaturedStickers#5fe7025b offset:int limit:int hash:int = messages.FeaturedStickers;
+ messages.getOldFeaturedStickers#7ed094a1 offset:int limit:int hash:long = messages.FeaturedStickers;
- messages.getRecentLocations#bbc45b09 peer:InputPeer limit:int hash:int = messages.Messages;
+ messages.getRecentLocations#702a40e0 peer:InputPeer limit:int hash:long = messages.Messages;
- messages.getRecentStickers#5ea192c9 flags:# attached:flags.0?true hash:int = messages.RecentStickers;
+ messages.getRecentStickers#9da9403b flags:# attached:flags.0?true hash:long = messages.RecentStickers;
- messages.getReplies#24b581ba peer:InputPeer msg_id:int offset_id:int offset_date:int add_offset:int limit:int max_id:int min_id:int hash:int = messages.Messages;
+ messages.getReplies#22ddd30c peer:InputPeer msg_id:int offset_id:int offset_date:int add_offset:int limit:int max_id:int min_id:int hash:long = messages.Messages;
- messages.getSavedGifs#83bf3d52 hash:int = messages.SavedGifs;
+ messages.getSavedGifs#5cf09635 hash:long = messages.SavedGifs;
- messages.getScheduledHistory#e2c2685b peer:InputPeer hash:int = messages.Messages;
+ messages.getScheduledHistory#f516760b peer:InputPeer hash:long = messages.Messages;
- messages.getStickers#43d4f2c emoticon:string hash:int = messages.Stickers;
+ messages.getStickers#d5a5d3a1 emoticon:string hash:long = messages.Stickers;
- messages.migrateChat#15a3b8e3 chat_id:int = Updates;
+ messages.migrateChat#a2875319 chat_id:long = Updates;
- messages.search#c352eec flags:# peer:InputPeer q:string from_id:flags.0?InputPeer top_msg_id:flags.1?int filter:MessagesFilter min_date:int max_date:int offset_id:int add_offset:int limit:int max_id:int min_id:int hash:int = messages.Messages;
+ messages.search#a0fda762 flags:# peer:InputPeer q:string from_id:flags.0?InputPeer top_msg_id:flags.1?int filter:MessagesFilter min_date:int max_date:int offset_id:int add_offset:int limit:int max_id:int min_id:int hash:long = messages.Messages;
- messages.searchStickerSets#c2b7d08b flags:# exclude_featured:flags.0?true q:string hash:int = messages.FoundStickerSets;
+ messages.searchStickerSets#35705b8a flags:# exclude_featured:flags.0?true q:string hash:long = messages.FoundStickerSets;
```

[`account.acceptAuthorization`](../../method/account.acceptAuthorization/README.md) , [`account.getAuthorizationForm`](../../method/account.getAuthorizationForm/README.md) , [`account.getThemes`](../../method/account.getThemes/README.md) , [`account.getWallPapers`](../../method/account.getWallPapers/README.md) , [`account.registerDevice`](../../method/account.registerDevice/README.md) , [`account.unregisterDevice`](../../method/account.unregisterDevice/README.md) , [`auth.exportLoginToken`](../../method/auth.exportLoginToken/README.md) , [`auth.importAuthorization`](../../method/auth.importAuthorization/README.md) , [`channels.getParticipants`](../../method/channels.getParticipants/README.md) , [`contacts.getContactIDs`](../../method/contacts.getContactIDs/README.md) , [`contacts.getContacts`](../../method/contacts.getContacts/README.md) , [`contacts.getTopPeers`](../../method/contacts.getTopPeers/README.md) , [`messages.addChatUser`](../../method/messages.addChatUser/README.md) , [`messages.deleteChat`](../../method/messages.deleteChat/README.md) , [`messages.deleteChatUser`](../../method/messages.deleteChatUser/README.md) , [`messages.editChatAdmin`](../../method/messages.editChatAdmin/README.md) , [`messages.editChatPhoto`](../../method/messages.editChatPhoto/README.md) , [`messages.editChatTitle`](../../method/messages.editChatTitle/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getChats`](../../method/messages.getChats/README.md) , [`messages.getCommonChats`](../../method/messages.getCommonChats/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.getFavedStickers`](../../method/messages.getFavedStickers/README.md) , [`messages.getFeaturedStickers`](../../method/messages.getFeaturedStickers/README.md) , [`messages.getFullChat`](../../method/messages.getFullChat/README.md) , [`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.getMaskStickers`](../../method/messages.getMaskStickers/README.md) , [`messages.getOldFeaturedStickers`](../../method/messages.getOldFeaturedStickers/README.md) , [`messages.getRecentLocations`](../../method/messages.getRecentLocations/README.md) , [`messages.getRecentStickers`](../../method/messages.getRecentStickers/README.md) , [`messages.getReplies`](../../method/messages.getReplies/README.md) , [`messages.getSavedGifs`](../../method/messages.getSavedGifs/README.md) , [`messages.getScheduledHistory`](../../method/messages.getScheduledHistory/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.migrateChat`](../../method/messages.migrateChat/README.md) , [`messages.search`](../../method/messages.search/README.md) , [`messages.searchStickerSets`](../../method/messages.searchStickerSets/README.md)

## Constructors `+4 ~128`

### Added 4

```diff
+ inputBotInlineMessageID64#b6d915d7 dc_id:int owner_id:long id:int access_hash:long = InputBotInlineMessageID;
+ inputStickerSetAnimatedEmojiAnimations#cde3739 = InputStickerSet;
+ sendMessageEmojiInteraction#25972bcb emoticon:string msg_id:int interaction:DataJSON = SendMessageAction;
+ sendMessageEmojiInteractionSeen#b665902e emoticon:string = SendMessageAction;
```

[`inputBotInlineMessageID64`](../../constructor/inputBotInlineMessageID64/README.md) , [`inputStickerSetAnimatedEmojiAnimations`](../../constructor/inputStickerSetAnimatedEmojiAnimations/README.md) , [`sendMessageEmojiInteraction`](../../constructor/sendMessageEmojiInteraction/README.md) , [`sendMessageEmojiInteractionSeen`](../../constructor/sendMessageEmojiInteractionSeen/README.md)

### Changed 128

```diff
- account.themes#7f676421 hash:int themes:Vector<Theme> = account.Themes;
+ account.themes#9a3d8c6d hash:long themes:Vector<Theme> = account.Themes;
- account.wallPapers#702b65a9 hash:int wallpapers:Vector<WallPaper> = account.WallPapers;
+ account.wallPapers#cdc3858c hash:long wallpapers:Vector<WallPaper> = account.WallPapers;
- auth.exportedAuthorization#df969c2d id:int bytes:bytes = auth.ExportedAuthorization;
+ auth.exportedAuthorization#b434e2b8 id:long bytes:bytes = auth.ExportedAuthorization;
- botInfo#98e81d3a user_id:int description:string commands:Vector<BotCommand> = BotInfo;
+ botInfo#1b74b335 user_id:long description:string commands:Vector<BotCommand> = BotInfo;
- channel#d31a961e flags:# creator:flags.0?true left:flags.2?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true signatures:flags.11?true min:flags.12?true scam:flags.19?true has_link:flags.20?true has_geo:flags.21?true slowmode_enabled:flags.22?true call_active:flags.23?true call_not_empty:flags.24?true fake:flags.25?true gigagroup:flags.26?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?Vector<RestrictionReason> admin_rights:flags.14?ChatAdminRights banned_rights:flags.15?ChatBannedRights default_banned_rights:flags.18?ChatBannedRights participants_count:flags.17?int = Chat;
+ channel#8261ac61 flags:# creator:flags.0?true left:flags.2?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true signatures:flags.11?true min:flags.12?true scam:flags.19?true has_link:flags.20?true has_geo:flags.21?true slowmode_enabled:flags.22?true call_active:flags.23?true call_not_empty:flags.24?true fake:flags.25?true gigagroup:flags.26?true id:long access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int restriction_reason:flags.9?Vector<RestrictionReason> admin_rights:flags.14?ChatAdminRights banned_rights:flags.15?ChatBannedRights default_banned_rights:flags.18?ChatBannedRights participants_count:flags.17?int = Chat;
- channelAdminLogEvent#3b5a3e40 id:long date:int user_id:int action:ChannelAdminLogEventAction = ChannelAdminLogEvent;
+ channelAdminLogEvent#1fad68cd id:long date:int user_id:long action:ChannelAdminLogEventAction = ChannelAdminLogEvent;
- channelAdminLogEventActionChangeLinkedChat#a26f881b prev_value:int new_value:int = ChannelAdminLogEventAction;
+ channelAdminLogEventActionChangeLinkedChat#50c7ac8 prev_value:long new_value:long = ChannelAdminLogEventAction;
- channelForbidden#289da732 flags:# broadcast:flags.5?true megagroup:flags.8?true id:int access_hash:long title:string until_date:flags.16?int = Chat;
+ channelForbidden#17d493d5 flags:# broadcast:flags.5?true megagroup:flags.8?true id:long access_hash:long title:string until_date:flags.16?int = Chat;
- channelFull#2f532f3c flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true id:int about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?int migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?int location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer theme_emoticon:flags.27?string = ChatFull;
+ channelFull#e9b27a17 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true id:long about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?long migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?long location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer theme_emoticon:flags.27?string = ChatFull;
- channelParticipant#15ebac1d user_id:int date:int = ChannelParticipant;
+ channelParticipant#c00c07c0 user_id:long date:int = ChannelParticipant;
- channelParticipantAdmin#ccbebbaf flags:# can_edit:flags.0?true self:flags.1?true user_id:int inviter_id:flags.1?int promoted_by:int date:int admin_rights:ChatAdminRights rank:flags.2?string = ChannelParticipant;
+ channelParticipantAdmin#34c3bb53 flags:# can_edit:flags.0?true self:flags.1?true user_id:long inviter_id:flags.1?long promoted_by:long date:int admin_rights:ChatAdminRights rank:flags.2?string = ChannelParticipant;
- channelParticipantBanned#50a1dfd6 flags:# left:flags.0?true peer:Peer kicked_by:int date:int banned_rights:ChatBannedRights = ChannelParticipant;
+ channelParticipantBanned#6df8014e flags:# left:flags.0?true peer:Peer kicked_by:long date:int banned_rights:ChatBannedRights = ChannelParticipant;
- channelParticipantCreator#447dca4b flags:# user_id:int admin_rights:ChatAdminRights rank:flags.0?string = ChannelParticipant;
+ channelParticipantCreator#2fe601d3 flags:# user_id:long admin_rights:ChatAdminRights rank:flags.0?string = ChannelParticipant;
- channelParticipantSelf#a3289a6d user_id:int inviter_id:int date:int = ChannelParticipant;
+ channelParticipantSelf#28a8bc67 user_id:long inviter_id:long date:int = ChannelParticipant;
- chat#3bda1bde flags:# creator:flags.0?true kicked:flags.1?true left:flags.2?true deactivated:flags.5?true call_active:flags.23?true call_not_empty:flags.24?true id:int title:string photo:ChatPhoto participants_count:int date:int version:int migrated_to:flags.6?InputChannel admin_rights:flags.14?ChatAdminRights default_banned_rights:flags.18?ChatBannedRights = Chat;
+ chat#41cbf256 flags:# creator:flags.0?true kicked:flags.1?true left:flags.2?true deactivated:flags.5?true call_active:flags.23?true call_not_empty:flags.24?true id:long title:string photo:ChatPhoto participants_count:int date:int version:int migrated_to:flags.6?InputChannel admin_rights:flags.14?ChatAdminRights default_banned_rights:flags.18?ChatBannedRights = Chat;
- chatAdminWithInvites#dfd2330f admin_id:int invites_count:int revoked_invites_count:int = ChatAdminWithInvites;
+ chatAdminWithInvites#f2ecef23 admin_id:long invites_count:int revoked_invites_count:int = ChatAdminWithInvites;
- chatEmpty#9ba2d800 id:int = Chat;
+ chatEmpty#29562865 id:long = Chat;
- chatForbidden#7328bdb id:int title:string = Chat;
+ chatForbidden#6592a1a7 id:long title:string = Chat;
- chatFull#49a0a5d9 flags:# can_set_username:flags.7?true has_scheduled:flags.8?true id:int about:string participants:ChatParticipants chat_photo:flags.2?Photo notify_settings:PeerNotifySettings exported_invite:flags.13?ExportedChatInvite bot_info:flags.3?Vector<BotInfo> pinned_msg_id:flags.6?int folder_id:flags.11?int call:flags.12?InputGroupCall ttl_period:flags.14?int groupcall_default_join_as:flags.15?Peer theme_emoticon:flags.16?string = ChatFull;
+ chatFull#4dbdc099 flags:# can_set_username:flags.7?true has_scheduled:flags.8?true id:long about:string participants:ChatParticipants chat_photo:flags.2?Photo notify_settings:PeerNotifySettings exported_invite:flags.13?ExportedChatInvite bot_info:flags.3?Vector<BotInfo> pinned_msg_id:flags.6?int folder_id:flags.11?int call:flags.12?InputGroupCall ttl_period:flags.14?int groupcall_default_join_as:flags.15?Peer theme_emoticon:flags.16?string = ChatFull;
- chatInviteExported#6e24fc9d flags:# revoked:flags.0?true permanent:flags.5?true link:string admin_id:int date:int start_date:flags.4?int expire_date:flags.1?int usage_limit:flags.2?int usage:flags.3?int = ExportedChatInvite;
+ chatInviteExported#b18105e8 flags:# revoked:flags.0?true permanent:flags.5?true link:string admin_id:long date:int start_date:flags.4?int expire_date:flags.1?int usage_limit:flags.2?int usage:flags.3?int = ExportedChatInvite;
- chatInviteImporter#1e3e6680 user_id:int date:int = ChatInviteImporter;
+ chatInviteImporter#b5cd5f4 user_id:long date:int = ChatInviteImporter;
- chatParticipant#c8d7493e user_id:int inviter_id:int date:int = ChatParticipant;
+ chatParticipant#c02d4007 user_id:long inviter_id:long date:int = ChatParticipant;
- chatParticipantAdmin#e2d6e436 user_id:int inviter_id:int date:int = ChatParticipant;
+ chatParticipantAdmin#a0933f5b user_id:long inviter_id:long date:int = ChatParticipant;
- chatParticipantCreator#da13538a user_id:int = ChatParticipant;
+ chatParticipantCreator#e46bcee4 user_id:long = ChatParticipant;
- chatParticipants#3f460fed chat_id:int participants:Vector<ChatParticipant> version:int = ChatParticipants;
+ chatParticipants#3cbc93f8 chat_id:long participants:Vector<ChatParticipant> version:int = ChatParticipants;
- chatParticipantsForbidden#fc900c2b flags:# chat_id:int self_participant:flags.0?ChatParticipant = ChatParticipants;
+ chatParticipantsForbidden#8763d3e1 flags:# chat_id:long self_participant:flags.0?ChatParticipant = ChatParticipants;
- contact#f911c994 user_id:int mutual:Bool = Contact;
+ contact#145ade0b user_id:long mutual:Bool = Contact;
- contactStatus#d3680c61 user_id:int status:UserStatus = ContactStatus;
+ contactStatus#16d9703b user_id:long status:UserStatus = ContactStatus;
- encryptedChat#fa56ce36 id:int access_hash:long date:int admin_id:int participant_id:int g_a_or_b:bytes key_fingerprint:long = EncryptedChat;
+ encryptedChat#61f0d4c7 id:int access_hash:long date:int admin_id:long participant_id:long g_a_or_b:bytes key_fingerprint:long = EncryptedChat;
- encryptedChatRequested#62718a82 flags:# folder_id:flags.0?int id:int access_hash:long date:int admin_id:int participant_id:int g_a:bytes = EncryptedChat;
+ encryptedChatRequested#48f1d94c flags:# folder_id:flags.0?int id:int access_hash:long date:int admin_id:long participant_id:long g_a:bytes = EncryptedChat;
- encryptedChatWaiting#3bf703dc id:int access_hash:long date:int admin_id:int participant_id:int = EncryptedChat;
+ encryptedChatWaiting#66b25953 id:int access_hash:long date:int admin_id:long participant_id:long = EncryptedChat;
- highScore#58fffcd0 pos:int user_id:int score:int = HighScore;
+ highScore#73a379eb pos:int user_id:long score:int = HighScore;
- importedContact#d0028438 user_id:int client_id:long = ImportedContact;
+ importedContact#c13e3c50 user_id:long client_id:long = ImportedContact;
- inputChannel#afeb712e channel_id:int access_hash:long = InputChannel;
+ inputChannel#f35aec28 channel_id:long access_hash:long = InputChannel;
- inputChannelFromMessage#2a286531 peer:InputPeer msg_id:int channel_id:int = InputChannel;
+ inputChannelFromMessage#5b934f9d peer:InputPeer msg_id:int channel_id:long = InputChannel;
- inputPeerChannel#20adaef8 channel_id:int access_hash:long = InputPeer;
+ inputPeerChannel#27bcbbfc channel_id:long access_hash:long = InputPeer;
- inputPeerChannelFromMessage#9c95f7bb peer:InputPeer msg_id:int channel_id:int = InputPeer;
+ inputPeerChannelFromMessage#bd2a0840 peer:InputPeer msg_id:int channel_id:long = InputPeer;
- inputPeerChat#179be863 chat_id:int = InputPeer;
+ inputPeerChat#35a95cb9 chat_id:long = InputPeer;
- inputPeerUser#7b8e7de6 user_id:int access_hash:long = InputPeer;
+ inputPeerUser#dde8a54c user_id:long access_hash:long = InputPeer;
- inputPeerUserFromMessage#17bae2e6 peer:InputPeer msg_id:int user_id:int = InputPeer;
+ inputPeerUserFromMessage#a87b0a1c peer:InputPeer msg_id:int user_id:long = InputPeer;
- inputPrivacyValueAllowChatParticipants#4c81c1ba chats:Vector<int> = InputPrivacyRule;
+ inputPrivacyValueAllowChatParticipants#840649cf chats:Vector<long> = InputPrivacyRule;
- inputPrivacyValueDisallowChatParticipants#d82363af chats:Vector<int> = InputPrivacyRule;
+ inputPrivacyValueDisallowChatParticipants#e94f0f86 chats:Vector<long> = InputPrivacyRule;
- inputThemeSettings#ff38f912 flags:# message_colors_animated:flags.2?true base_theme:BaseTheme accent_color:int message_colors:flags.0?Vector<int> wallpaper:flags.1?InputWallPaper wallpaper_settings:flags.1?WallPaperSettings = InputThemeSettings;
+ inputThemeSettings#8fde504f flags:# message_colors_animated:flags.2?true base_theme:BaseTheme accent_color:int outbox_accent_color:flags.3?int message_colors:flags.0?Vector<int> wallpaper:flags.1?InputWallPaper wallpaper_settings:flags.1?WallPaperSettings = InputThemeSettings;
- inputUser#d8292816 user_id:int access_hash:long = InputUser;
+ inputUser#f21158c6 user_id:long access_hash:long = InputUser;
- inputUserFromMessage#2d117597 peer:InputPeer msg_id:int user_id:int = InputUser;
+ inputUserFromMessage#1da448e2 peer:InputPeer msg_id:int user_id:long = InputUser;
- message#bce383d2 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true from_scheduled:flags.18?true legacy:flags.19?true edit_hide:flags.21?true pinned:flags.24?true id:int from_id:flags.8?Peer peer_id:Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?int reply_to:flags.3?MessageReplyHeader date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int forwards:flags.10?int replies:flags.23?MessageReplies edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long restriction_reason:flags.22?Vector<RestrictionReason> ttl_period:flags.25?int = Message;
+ message#85d6cbe2 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true from_scheduled:flags.18?true legacy:flags.19?true edit_hide:flags.21?true pinned:flags.24?true id:int from_id:flags.8?Peer peer_id:Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?long reply_to:flags.3?MessageReplyHeader date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int forwards:flags.10?int replies:flags.23?MessageReplies edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long restriction_reason:flags.22?Vector<RestrictionReason> ttl_period:flags.25?int = Message;
- messageActionChannelMigrateFrom#b055eaee title:string chat_id:int = MessageAction;
+ messageActionChannelMigrateFrom#ea3948e9 title:string chat_id:long = MessageAction;
- messageActionChatAddUser#488a7337 users:Vector<int> = MessageAction;
+ messageActionChatAddUser#15cefd00 users:Vector<long> = MessageAction;
- messageActionChatCreate#a6638b9a title:string users:Vector<int> = MessageAction;
+ messageActionChatCreate#bd47cbad title:string users:Vector<long> = MessageAction;
- messageActionChatDeleteUser#b2ae9b0c user_id:int = MessageAction;
+ messageActionChatDeleteUser#a43f30cc user_id:long = MessageAction;
- messageActionChatJoinedByLink#f89cf5e8 inviter_id:int = MessageAction;
+ messageActionChatJoinedByLink#31224c3 inviter_id:long = MessageAction;
- messageActionChatMigrateTo#51bdb021 channel_id:int = MessageAction;
+ messageActionChatMigrateTo#e1037f92 channel_id:long = MessageAction;
- messageActionInviteToGroupCall#76b9f11a call:InputGroupCall users:Vector<int> = MessageAction;
+ messageActionInviteToGroupCall#502f92f7 call:InputGroupCall users:Vector<long> = MessageAction;
- messageEntityMentionName#352dca58 offset:int length:int user_id:int = MessageEntity;
+ messageEntityMentionName#dc7b1140 offset:int length:int user_id:long = MessageEntity;
- messageMediaContact#cbf24940 phone_number:string first_name:string last_name:string vcard:string user_id:int = MessageMedia;
+ messageMediaContact#70322949 phone_number:string first_name:string last_name:string vcard:string user_id:long = MessageMedia;
- messageReplies#4128faac flags:# comments:flags.0?true replies:int replies_pts:int recent_repliers:flags.1?Vector<Peer> channel_id:flags.0?int max_id:flags.2?int read_max_id:flags.3?int = MessageReplies;
+ messageReplies#83d60fc2 flags:# comments:flags.0?true replies:int replies_pts:int recent_repliers:flags.1?Vector<Peer> channel_id:flags.0?long max_id:flags.2?int read_max_id:flags.3?int = MessageReplies;
- messages.allStickers#edfd405f hash:int sets:Vector<StickerSet> = messages.AllStickers;
+ messages.allStickers#cdbbcebb hash:long sets:Vector<StickerSet> = messages.AllStickers;
- messages.favedStickers#f37f2f16 hash:int packs:Vector<StickerPack> stickers:Vector<Document> = messages.FavedStickers;
+ messages.favedStickers#2cb51097 hash:long packs:Vector<StickerPack> stickers:Vector<Document> = messages.FavedStickers;
- messages.featuredStickers#b6abc341 hash:int count:int sets:Vector<StickerSetCovered> unread:Vector<long> = messages.FeaturedStickers;
+ messages.featuredStickers#84c02310 hash:long count:int sets:Vector<StickerSetCovered> unread:Vector<long> = messages.FeaturedStickers;
- messages.foundStickerSets#5108d648 hash:int sets:Vector<StickerSetCovered> = messages.FoundStickerSets;
+ messages.foundStickerSets#8af09dd2 hash:long sets:Vector<StickerSetCovered> = messages.FoundStickerSets;
- messages.recentStickers#22f3afb3 hash:int packs:Vector<StickerPack> stickers:Vector<Document> dates:Vector<int> = messages.RecentStickers;
+ messages.recentStickers#88d37c56 hash:long packs:Vector<StickerPack> stickers:Vector<Document> dates:Vector<int> = messages.RecentStickers;
- messages.savedGifs#2e0709a5 hash:int gifs:Vector<Document> = messages.SavedGifs;
+ messages.savedGifs#84a02a0d hash:long gifs:Vector<Document> = messages.SavedGifs;
- messages.stickers#e4599bbd hash:int stickers:Vector<Document> = messages.Stickers;
+ messages.stickers#30a6ec7e hash:long stickers:Vector<Document> = messages.Stickers;
- messageUserVote#a28e5559 user_id:int option:bytes date:int = MessageUserVote;
+ messageUserVote#34d247b4 user_id:long option:bytes date:int = MessageUserVote;
- messageUserVoteInputOption#36377430 user_id:int date:int = MessageUserVote;
+ messageUserVoteInputOption#3ca5b0ec user_id:long date:int = MessageUserVote;
- messageUserVoteMultiple#e8fe0de user_id:int options:Vector<bytes> date:int = MessageUserVote;
+ messageUserVoteMultiple#8a65e557 user_id:long options:Vector<bytes> date:int = MessageUserVote;
- payments.paymentForm#8d0b2415 flags:# can_save_credentials:flags.2?true password_missing:flags.3?true form_id:long bot_id:int invoice:Invoice provider_id:int url:string native_provider:flags.4?string native_params:flags.4?DataJSON saved_info:flags.0?PaymentRequestedInfo saved_credentials:flags.1?PaymentSavedCredentials users:Vector<User> = payments.PaymentForm;
+ payments.paymentForm#1694761b flags:# can_save_credentials:flags.2?true password_missing:flags.3?true form_id:long bot_id:long invoice:Invoice provider_id:long url:string native_provider:flags.4?string native_params:flags.4?DataJSON saved_info:flags.0?PaymentRequestedInfo saved_credentials:flags.1?PaymentSavedCredentials users:Vector<User> = payments.PaymentForm;
- payments.paymentReceipt#10b555d0 flags:# date:int bot_id:int provider_id:int title:string description:string photo:flags.2?WebDocument invoice:Invoice info:flags.0?PaymentRequestedInfo shipping:flags.1?ShippingOption tip_amount:flags.3?long currency:string total_amount:long credentials_title:string users:Vector<User> = payments.PaymentReceipt;
+ payments.paymentReceipt#70c4fe03 flags:# date:int bot_id:long provider_id:long title:string description:string photo:flags.2?WebDocument invoice:Invoice info:flags.0?PaymentRequestedInfo shipping:flags.1?ShippingOption tip_amount:flags.3?long currency:string total_amount:long credentials_title:string users:Vector<User> = payments.PaymentReceipt;
- peerChannel#bddde532 channel_id:int = Peer;
+ peerChannel#a2a5371e channel_id:long = Peer;
- peerChat#bad0e5bb chat_id:int = Peer;
+ peerChat#36c6019a chat_id:long = Peer;
- peerUser#9db1bc6d user_id:int = Peer;
+ peerUser#59511722 user_id:long = Peer;
- phoneCall#8742ae7f flags:# p2p_allowed:flags.5?true video:flags.6?true id:long access_hash:long date:int admin_id:int participant_id:int g_a_or_b:bytes key_fingerprint:long protocol:PhoneCallProtocol connections:Vector<PhoneConnection> start_date:int = PhoneCall;
+ phoneCall#967f7c67 flags:# p2p_allowed:flags.5?true video:flags.6?true id:long access_hash:long date:int admin_id:long participant_id:long g_a_or_b:bytes key_fingerprint:long protocol:PhoneCallProtocol connections:Vector<PhoneConnection> start_date:int = PhoneCall;
- phoneCallAccepted#997c454a flags:# video:flags.6?true id:long access_hash:long date:int admin_id:int participant_id:int g_b:bytes protocol:PhoneCallProtocol = PhoneCall;
+ phoneCallAccepted#3660c311 flags:# video:flags.6?true id:long access_hash:long date:int admin_id:long participant_id:long g_b:bytes protocol:PhoneCallProtocol = PhoneCall;
- phoneCallRequested#87eabb53 flags:# video:flags.6?true id:long access_hash:long date:int admin_id:int participant_id:int g_a_hash:bytes protocol:PhoneCallProtocol = PhoneCall;
+ phoneCallRequested#14b0ed0c flags:# video:flags.6?true id:long access_hash:long date:int admin_id:long participant_id:long g_a_hash:bytes protocol:PhoneCallProtocol = PhoneCall;
- phoneCallWaiting#1b8f4ad1 flags:# video:flags.6?true id:long access_hash:long date:int admin_id:int participant_id:int protocol:PhoneCallProtocol receive_date:flags.0?int = PhoneCall;
+ phoneCallWaiting#c5226f17 flags:# video:flags.6?true id:long access_hash:long date:int admin_id:long participant_id:long protocol:PhoneCallProtocol receive_date:flags.0?int = PhoneCall;
- pollResults#badcc1a3 flags:# min:flags.0?true results:flags.1?Vector<PollAnswerVoters> total_voters:flags.2?int recent_voters:flags.3?Vector<int> solution:flags.4?string solution_entities:flags.4?Vector<MessageEntity> = PollResults;
+ pollResults#dcb82ea3 flags:# min:flags.0?true results:flags.1?Vector<PollAnswerVoters> total_voters:flags.2?int recent_voters:flags.3?Vector<long> solution:flags.4?string solution_entities:flags.4?Vector<MessageEntity> = PollResults;
- privacyValueAllowChatParticipants#18be796b chats:Vector<int> = PrivacyRule;
+ privacyValueAllowChatParticipants#6b134e8e chats:Vector<long> = PrivacyRule;
- privacyValueAllowUsers#4d5bbe0c users:Vector<int> = PrivacyRule;
+ privacyValueAllowUsers#b8905fb2 users:Vector<long> = PrivacyRule;
- privacyValueDisallowChatParticipants#acae0690 chats:Vector<int> = PrivacyRule;
+ privacyValueDisallowChatParticipants#41c87565 chats:Vector<long> = PrivacyRule;
- privacyValueDisallowUsers#c7f49b7 users:Vector<int> = PrivacyRule;
+ privacyValueDisallowUsers#e4621141 users:Vector<long> = PrivacyRule;
- recentMeUrlChat#a01b22f9 url:string chat_id:int = RecentMeUrl;
+ recentMeUrlChat#b2da71d2 url:string chat_id:long = RecentMeUrl;
- recentMeUrlUser#8dbc3336 url:string user_id:int = RecentMeUrl;
+ recentMeUrlUser#b92c09e2 url:string user_id:long = RecentMeUrl;
- sponsoredMessage#f671f0d1 flags:# random_id:bytes peer_id:Peer from_id:Peer message:string media:flags.0?MessageMedia entities:flags.1?Vector<MessageEntity> = SponsoredMessage;
+ sponsoredMessage#2a3c381f flags:# random_id:bytes from_id:Peer start_param:flags.0?string message:string entities:flags.1?Vector<MessageEntity> = SponsoredMessage;
- statsGroupTopAdmin#6014f412 user_id:int deleted:int kicked:int banned:int = StatsGroupTopAdmin;
+ statsGroupTopAdmin#d7584c87 user_id:long deleted:int kicked:int banned:int = StatsGroupTopAdmin;
- statsGroupTopInviter#31962a4c user_id:int invitations:int = StatsGroupTopInviter;
+ statsGroupTopInviter#535f779d user_id:long invitations:int = StatsGroupTopInviter;
- statsGroupTopPoster#18f3d0f7 user_id:int messages:int avg_chars:int = StatsGroupTopPoster;
+ statsGroupTopPoster#9d04af9b user_id:long messages:int avg_chars:int = StatsGroupTopPoster;
- themeSettings#8db4e76c flags:# message_colors_animated:flags.2?true base_theme:BaseTheme accent_color:int message_colors:flags.0?Vector<int> wallpaper:flags.1?WallPaper = ThemeSettings;
+ themeSettings#fa58b6d4 flags:# message_colors_animated:flags.2?true base_theme:BaseTheme accent_color:int outbox_accent_color:flags.3?int message_colors:flags.0?Vector<int> wallpaper:flags.1?WallPaper = ThemeSettings;
- updateBotCallbackQuery#e73547e1 flags:# query_id:long user_id:int peer:Peer msg_id:int chat_instance:long data:flags.0?bytes game_short_name:flags.1?string = Update;
+ updateBotCallbackQuery#b9cfc48d flags:# query_id:long user_id:long peer:Peer msg_id:int chat_instance:long data:flags.0?bytes game_short_name:flags.1?string = Update;
- updateBotCommands#cf7e0873 peer:Peer bot_id:int commands:Vector<BotCommand> = Update;
+ updateBotCommands#4d712f2e peer:Peer bot_id:long commands:Vector<BotCommand> = Update;
- updateBotInlineQuery#3f2038db flags:# query_id:long user_id:int query:string geo:flags.0?GeoPoint peer_type:flags.1?InlineQueryPeerType offset:string = Update;
+ updateBotInlineQuery#496f379c flags:# query_id:long user_id:long query:string geo:flags.0?GeoPoint peer_type:flags.1?InlineQueryPeerType offset:string = Update;
- updateBotInlineSend#e48f964 flags:# user_id:int query:string geo:flags.0?GeoPoint id:string msg_id:flags.1?InputBotInlineMessageID = Update;
+ updateBotInlineSend#12f12a07 flags:# user_id:long query:string geo:flags.0?GeoPoint id:string msg_id:flags.1?InputBotInlineMessageID = Update;
- updateBotPrecheckoutQuery#5d2f3aa9 flags:# query_id:long user_id:int payload:bytes info:flags.0?PaymentRequestedInfo shipping_option_id:flags.1?string currency:string total_amount:long = Update;
+ updateBotPrecheckoutQuery#8caa9a96 flags:# query_id:long user_id:long payload:bytes info:flags.0?PaymentRequestedInfo shipping_option_id:flags.1?string currency:string total_amount:long = Update;
- updateBotShippingQuery#e0cdc940 query_id:long user_id:int payload:bytes shipping_address:PostAddress = Update;
+ updateBotShippingQuery#b5aefd7d query_id:long user_id:long payload:bytes shipping_address:PostAddress = Update;
- updateBotStopped#7f9488a user_id:int date:int stopped:Bool qts:int = Update;
+ updateBotStopped#c4870a49 user_id:long date:int stopped:Bool qts:int = Update;
- updateChannel#b6d45656 channel_id:int = Update;
+ updateChannel#635b4c09 channel_id:long = Update;
- updateChannelAvailableMessages#70db6837 channel_id:int available_min_id:int = Update;
+ updateChannelAvailableMessages#b23fc698 channel_id:long available_min_id:int = Update;
- updateChannelMessageForwards#6e8a84df channel_id:int id:int forwards:int = Update;
+ updateChannelMessageForwards#d29a27f4 channel_id:long id:int forwards:int = Update;
- updateChannelMessageViews#98a12b4b channel_id:int id:int views:int = Update;
+ updateChannelMessageViews#f226ac08 channel_id:long id:int views:int = Update;
- updateChannelParticipant#7fecb1ec flags:# channel_id:int date:int actor_id:int user_id:int prev_participant:flags.0?ChannelParticipant new_participant:flags.1?ChannelParticipant invite:flags.2?ExportedChatInvite qts:int = Update;
+ updateChannelParticipant#985d3abb flags:# channel_id:long date:int actor_id:long user_id:long prev_participant:flags.0?ChannelParticipant new_participant:flags.1?ChannelParticipant invite:flags.2?ExportedChatInvite qts:int = Update;
- updateChannelReadMessagesContents#89893b45 channel_id:int messages:Vector<int> = Update;
+ updateChannelReadMessagesContents#44bdd535 channel_id:long messages:Vector<int> = Update;
- updateChannelTooLong#eb0467fb flags:# channel_id:int pts:flags.0?int = Update;
+ updateChannelTooLong#108d941f flags:# channel_id:long pts:flags.0?int = Update;
- updateChannelUserTyping#6b171718 flags:# channel_id:int top_msg_id:flags.0?int from_id:Peer action:SendMessageAction = Update;
+ updateChannelUserTyping#8c88c923 flags:# channel_id:long top_msg_id:flags.0?int from_id:Peer action:SendMessageAction = Update;
- updateChannelWebPage#40771900 channel_id:int webpage:WebPage pts:int pts_count:int = Update;
+ updateChannelWebPage#2f2ba99f channel_id:long webpage:WebPage pts:int pts_count:int = Update;
- updateChat#1330a196 chat_id:int = Update;
+ updateChat#f89a6a4e chat_id:long = Update;
- updateChatParticipant#f3b3781f flags:# chat_id:int date:int actor_id:int user_id:int prev_participant:flags.0?ChatParticipant new_participant:flags.1?ChatParticipant invite:flags.2?ExportedChatInvite qts:int = Update;
+ updateChatParticipant#d087663a flags:# chat_id:long date:int actor_id:long user_id:long prev_participant:flags.0?ChatParticipant new_participant:flags.1?ChatParticipant invite:flags.2?ExportedChatInvite qts:int = Update;
- updateChatParticipantAdd#ea4b0e5c chat_id:int user_id:int inviter_id:int date:int version:int = Update;
+ updateChatParticipantAdd#3dda5451 chat_id:long user_id:long inviter_id:long date:int version:int = Update;
- updateChatParticipantAdmin#b6901959 chat_id:int user_id:int is_admin:Bool version:int = Update;
+ updateChatParticipantAdmin#d7ca61a2 chat_id:long user_id:long is_admin:Bool version:int = Update;
- updateChatParticipantDelete#6e5f8c22 chat_id:int user_id:int version:int = Update;
+ updateChatParticipantDelete#e32f3d77 chat_id:long user_id:long version:int = Update;
- updateChatUserTyping#86cadb6c chat_id:int from_id:Peer action:SendMessageAction = Update;
+ updateChatUserTyping#83487af0 chat_id:long from_id:Peer action:SendMessageAction = Update;
- updateDeleteChannelMessages#c37521c9 channel_id:int messages:Vector<int> pts:int pts_count:int = Update;
+ updateDeleteChannelMessages#c32d5b12 channel_id:long messages:Vector<int> pts:int pts_count:int = Update;
- updateGroupCall#a45eb99b chat_id:int call:GroupCall = Update;
+ updateGroupCall#14b24500 chat_id:long call:GroupCall = Update;
- updateInlineBotCallbackQuery#f9d27a5a flags:# query_id:long user_id:int msg_id:InputBotInlineMessageID chat_instance:long data:flags.0?bytes game_short_name:flags.1?string = Update;
+ updateInlineBotCallbackQuery#691e9052 flags:# query_id:long user_id:long msg_id:InputBotInlineMessageID chat_instance:long data:flags.0?bytes game_short_name:flags.1?string = Update;
- updateMessagePollVote#37f69f0b poll_id:long user_id:int options:Vector<bytes> qts:int = Update;
+ updateMessagePollVote#106395c9 poll_id:long user_id:long options:Vector<bytes> qts:int = Update;
- updatePinnedChannelMessages#8588878b flags:# pinned:flags.0?true channel_id:int messages:Vector<int> pts:int pts_count:int = Update;
+ updatePinnedChannelMessages#5bb98608 flags:# pinned:flags.0?true channel_id:long messages:Vector<int> pts:int pts_count:int = Update;
- updateReadChannelDiscussionInbox#1cc7de54 flags:# channel_id:int top_msg_id:int read_max_id:int broadcast_id:flags.0?int broadcast_post:flags.0?int = Update;
+ updateReadChannelDiscussionInbox#d6b19546 flags:# channel_id:long top_msg_id:int read_max_id:int broadcast_id:flags.0?long broadcast_post:flags.0?int = Update;
- updateReadChannelDiscussionOutbox#4638a26c channel_id:int top_msg_id:int read_max_id:int = Update;
+ updateReadChannelDiscussionOutbox#695c9e7c channel_id:long top_msg_id:int read_max_id:int = Update;
- updateReadChannelInbox#330b5424 flags:# folder_id:flags.0?int channel_id:int max_id:int still_unread_count:int pts:int = Update;
+ updateReadChannelInbox#922e6e10 flags:# folder_id:flags.0?int channel_id:long max_id:int still_unread_count:int pts:int = Update;
- updateReadChannelOutbox#25d6c9c7 channel_id:int max_id:int = Update;
+ updateReadChannelOutbox#b75f99a9 channel_id:long max_id:int = Update;
- updateShortChatMessage#1157b858 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true id:int from_id:int chat_id:int message:string pts:int pts_count:int date:int fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?int reply_to:flags.3?MessageReplyHeader entities:flags.7?Vector<MessageEntity> ttl_period:flags.25?int = Updates;
+ updateShortChatMessage#4d6deea5 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true id:int from_id:long chat_id:long message:string pts:int pts_count:int date:int fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?long reply_to:flags.3?MessageReplyHeader entities:flags.7?Vector<MessageEntity> ttl_period:flags.25?int = Updates;
- updateShortMessage#faeff833 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true id:int user_id:int message:string pts:int pts_count:int date:int fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?int reply_to:flags.3?MessageReplyHeader entities:flags.7?Vector<MessageEntity> ttl_period:flags.25?int = Updates;
+ updateShortMessage#313bc7f8 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true id:int user_id:long message:string pts:int pts_count:int date:int fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?long reply_to:flags.3?MessageReplyHeader entities:flags.7?Vector<MessageEntity> ttl_period:flags.25?int = Updates;
- updateUserName#a7332b73 user_id:int first_name:string last_name:string username:string = Update;
+ updateUserName#c3f202e0 user_id:long first_name:string last_name:string username:string = Update;
- updateUserPhone#12b9417b user_id:int phone:string = Update;
+ updateUserPhone#5492a13 user_id:long phone:string = Update;
- updateUserPhoto#95313b0c user_id:int date:int photo:UserProfilePhoto previous:Bool = Update;
+ updateUserPhoto#f227868c user_id:long date:int photo:UserProfilePhoto previous:Bool = Update;
- updateUserStatus#1bfbd823 user_id:int status:UserStatus = Update;
+ updateUserStatus#e5bdf8de user_id:long status:UserStatus = Update;
- updateUserTyping#5c486927 user_id:int action:SendMessageAction = Update;
+ updateUserTyping#c01e857f user_id:long action:SendMessageAction = Update;
- user#938458c1 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true support:flags.23?true scam:flags.24?true apply_min_photo:flags.25?true fake:flags.26?true id:int access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?Vector<RestrictionReason> bot_inline_placeholder:flags.19?string lang_code:flags.22?string = User;
+ user#3ff6ecb0 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true support:flags.23?true scam:flags.24?true apply_min_photo:flags.25?true fake:flags.26?true id:long access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?Vector<RestrictionReason> bot_inline_placeholder:flags.19?string lang_code:flags.22?string = User;
- userEmpty#200250ba id:int = User;
+ userEmpty#d3bc4b7a id:long = User;
- webAuthorization#cac943f2 hash:long bot_id:int domain:string browser:string platform:string date_created:int date_active:int ip:string region:string = WebAuthorization;
+ webAuthorization#a6f8f452 hash:long bot_id:long domain:string browser:string platform:string date_created:int date_active:int ip:string region:string = WebAuthorization;
```

[`account.themes`](../../constructor/account.themes/README.md) , [`account.wallPapers`](../../constructor/account.wallPapers/README.md) , [`auth.exportedAuthorization`](../../constructor/auth.exportedAuthorization/README.md) , [`botInfo`](../../constructor/botInfo/README.md) , [`channel`](../../constructor/channel/README.md) , [`channelAdminLogEvent`](../../constructor/channelAdminLogEvent/README.md) , [`channelAdminLogEventActionChangeLinkedChat`](../../constructor/channelAdminLogEventActionChangeLinkedChat/README.md) , [`channelForbidden`](../../constructor/channelForbidden/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`channelParticipant`](../../constructor/channelParticipant/README.md) , [`channelParticipantAdmin`](../../constructor/channelParticipantAdmin/README.md) , [`channelParticipantBanned`](../../constructor/channelParticipantBanned/README.md) , [`channelParticipantCreator`](../../constructor/channelParticipantCreator/README.md) , [`channelParticipantSelf`](../../constructor/channelParticipantSelf/README.md) , [`chat`](../../constructor/chat/README.md) , [`chatAdminWithInvites`](../../constructor/chatAdminWithInvites/README.md) , [`chatEmpty`](../../constructor/chatEmpty/README.md) , [`chatForbidden`](../../constructor/chatForbidden/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`chatInviteExported`](../../constructor/chatInviteExported/README.md) , [`chatInviteImporter`](../../constructor/chatInviteImporter/README.md) , [`chatParticipant`](../../constructor/chatParticipant/README.md) , [`chatParticipantAdmin`](../../constructor/chatParticipantAdmin/README.md) , [`chatParticipantCreator`](../../constructor/chatParticipantCreator/README.md) , [`chatParticipants`](../../constructor/chatParticipants/README.md) , [`chatParticipantsForbidden`](../../constructor/chatParticipantsForbidden/README.md) , [`contact`](../../constructor/contact/README.md) , [`contactStatus`](../../constructor/contactStatus/README.md) , [`encryptedChat`](../../constructor/encryptedChat/README.md) , [`encryptedChatRequested`](../../constructor/encryptedChatRequested/README.md) , [`encryptedChatWaiting`](../../constructor/encryptedChatWaiting/README.md) , [`highScore`](../../constructor/highScore/README.md) , [`importedContact`](../../constructor/importedContact/README.md) , [`inputChannel`](../../constructor/inputChannel/README.md) , [`inputChannelFromMessage`](../../constructor/inputChannelFromMessage/README.md) , [`inputPeerChannel`](../../constructor/inputPeerChannel/README.md) , [`inputPeerChannelFromMessage`](../../constructor/inputPeerChannelFromMessage/README.md) , [`inputPeerChat`](../../constructor/inputPeerChat/README.md) , [`inputPeerUser`](../../constructor/inputPeerUser/README.md) , [`inputPeerUserFromMessage`](../../constructor/inputPeerUserFromMessage/README.md) , [`inputPrivacyValueAllowChatParticipants`](../../constructor/inputPrivacyValueAllowChatParticipants/README.md) , [`inputPrivacyValueDisallowChatParticipants`](../../constructor/inputPrivacyValueDisallowChatParticipants/README.md) , [`inputThemeSettings`](../../constructor/inputThemeSettings/README.md) , [`inputUser`](../../constructor/inputUser/README.md) , [`inputUserFromMessage`](../../constructor/inputUserFromMessage/README.md) , [`message`](../../constructor/message/README.md) , [`messageActionChannelMigrateFrom`](../../constructor/messageActionChannelMigrateFrom/README.md) , [`messageActionChatAddUser`](../../constructor/messageActionChatAddUser/README.md) , [`messageActionChatCreate`](../../constructor/messageActionChatCreate/README.md) , [`messageActionChatDeleteUser`](../../constructor/messageActionChatDeleteUser/README.md) , [`messageActionChatJoinedByLink`](../../constructor/messageActionChatJoinedByLink/README.md) , [`messageActionChatMigrateTo`](../../constructor/messageActionChatMigrateTo/README.md) , [`messageActionInviteToGroupCall`](../../constructor/messageActionInviteToGroupCall/README.md) , [`messageEntityMentionName`](../../constructor/messageEntityMentionName/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageReplies`](../../constructor/messageReplies/README.md) , [`messages.allStickers`](../../constructor/messages.allStickers/README.md) , [`messages.favedStickers`](../../constructor/messages.favedStickers/README.md) , [`messages.featuredStickers`](../../constructor/messages.featuredStickers/README.md) , [`messages.foundStickerSets`](../../constructor/messages.foundStickerSets/README.md) , [`messages.recentStickers`](../../constructor/messages.recentStickers/README.md) , [`messages.savedGifs`](../../constructor/messages.savedGifs/README.md) , [`messages.stickers`](../../constructor/messages.stickers/README.md) , [`payments.paymentForm`](../../constructor/payments.paymentForm/README.md) , [`payments.paymentReceipt`](../../constructor/payments.paymentReceipt/README.md) , [`peerChannel`](../../constructor/peerChannel/README.md) , [`peerChat`](../../constructor/peerChat/README.md) , [`peerUser`](../../constructor/peerUser/README.md) , [`phoneCall`](../../constructor/phoneCall/README.md) , [`phoneCallAccepted`](../../constructor/phoneCallAccepted/README.md) , [`phoneCallRequested`](../../constructor/phoneCallRequested/README.md) , [`phoneCallWaiting`](../../constructor/phoneCallWaiting/README.md) , [`pollResults`](../../constructor/pollResults/README.md) , [`privacyValueAllowChatParticipants`](../../constructor/privacyValueAllowChatParticipants/README.md) , [`privacyValueAllowUsers`](../../constructor/privacyValueAllowUsers/README.md) , [`privacyValueDisallowChatParticipants`](../../constructor/privacyValueDisallowChatParticipants/README.md) , [`privacyValueDisallowUsers`](../../constructor/privacyValueDisallowUsers/README.md) , [`recentMeUrlChat`](../../constructor/recentMeUrlChat/README.md) , [`recentMeUrlUser`](../../constructor/recentMeUrlUser/README.md) , [`sponsoredMessage`](../../constructor/sponsoredMessage/README.md) , [`statsGroupTopAdmin`](../../constructor/statsGroupTopAdmin/README.md) , [`statsGroupTopInviter`](../../constructor/statsGroupTopInviter/README.md) , [`statsGroupTopPoster`](../../constructor/statsGroupTopPoster/README.md) , [`themeSettings`](../../constructor/themeSettings/README.md) , [`updateBotCallbackQuery`](../../constructor/updateBotCallbackQuery/README.md) , [`updateBotCommands`](../../constructor/updateBotCommands/README.md) , [`updateBotInlineQuery`](../../constructor/updateBotInlineQuery/README.md) , [`updateBotInlineSend`](../../constructor/updateBotInlineSend/README.md) , [`updateBotPrecheckoutQuery`](../../constructor/updateBotPrecheckoutQuery/README.md) , [`updateBotShippingQuery`](../../constructor/updateBotShippingQuery/README.md) , [`updateBotStopped`](../../constructor/updateBotStopped/README.md) , [`updateChannel`](../../constructor/updateChannel/README.md) , [`updateChannelAvailableMessages`](../../constructor/updateChannelAvailableMessages/README.md) , [`updateChannelMessageForwards`](../../constructor/updateChannelMessageForwards/README.md) , [`updateChannelMessageViews`](../../constructor/updateChannelMessageViews/README.md) , [`updateChannelParticipant`](../../constructor/updateChannelParticipant/README.md) , [`updateChannelReadMessagesContents`](../../constructor/updateChannelReadMessagesContents/README.md) , [`updateChannelTooLong`](../../constructor/updateChannelTooLong/README.md) , [`updateChannelUserTyping`](../../constructor/updateChannelUserTyping/README.md) , [`updateChannelWebPage`](../../constructor/updateChannelWebPage/README.md) , [`updateChat`](../../constructor/updateChat/README.md) , [`updateChatParticipant`](../../constructor/updateChatParticipant/README.md) , [`updateChatParticipantAdd`](../../constructor/updateChatParticipantAdd/README.md) , [`updateChatParticipantAdmin`](../../constructor/updateChatParticipantAdmin/README.md) , [`updateChatParticipantDelete`](../../constructor/updateChatParticipantDelete/README.md) , [`updateChatUserTyping`](../../constructor/updateChatUserTyping/README.md) , [`updateDeleteChannelMessages`](../../constructor/updateDeleteChannelMessages/README.md) , [`updateGroupCall`](../../constructor/updateGroupCall/README.md) , [`updateInlineBotCallbackQuery`](../../constructor/updateInlineBotCallbackQuery/README.md) , [`updateMessagePollVote`](../../constructor/updateMessagePollVote/README.md) , [`updatePinnedChannelMessages`](../../constructor/updatePinnedChannelMessages/README.md) , [`updateReadChannelDiscussionInbox`](../../constructor/updateReadChannelDiscussionInbox/README.md) , [`updateReadChannelDiscussionOutbox`](../../constructor/updateReadChannelDiscussionOutbox/README.md) , [`updateReadChannelInbox`](../../constructor/updateReadChannelInbox/README.md) , [`updateReadChannelOutbox`](../../constructor/updateReadChannelOutbox/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateUserName`](../../constructor/updateUserName/README.md) , [`updateUserPhone`](../../constructor/updateUserPhone/README.md) , [`updateUserStatus`](../../constructor/updateUserStatus/README.md) , [`updateUserTyping`](../../constructor/updateUserTyping/README.md) , [`user`](../../constructor/user/README.md) , [`userEmpty`](../../constructor/userEmpty/README.md) , [`webAuthorization`](../../constructor/webAuthorization/README.md)
