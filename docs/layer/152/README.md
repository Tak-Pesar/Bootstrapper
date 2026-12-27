[Overview](../../README.md) / [Layers](../../layers.md) / Layer 152

# Layer 152

Compared with layer 151

* Date : 2023-02-02
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/5b063a18076325d15f75c65b8d654a69d539d092/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 151](../../layer/151/README.md)
* Next : [Layer 154](../../layer/154/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/152/](https://tl.liveproto.dev/layer/152/)

## Methods `+12 ~4`

### Added 12

```diff
+ account.deleteAutoSaveExceptions#53bc0020 = Bool;
+ account.getAutoSaveSettings#adcbbcda = account.AutoSaveSettings;
+ account.getDefaultGroupPhotoEmojis#915860ae hash:long = EmojiList;
+ account.getDefaultProfilePhotoEmojis#e2750328 hash:long = EmojiList;
+ account.saveAutoSaveSettings#d69b8361 flags:# users:flags.0?true chats:flags.1?true broadcasts:flags.2?true peer:flags.3?InputPeer settings:AutoSaveSettings = Bool;
+ auth.requestFirebaseSms#89464b50 flags:# phone_number:string phone_code_hash:string safety_net_token:flags.0?string ios_push_secret:flags.1?string = Bool;
+ messages.getEmojiGroups#7488ce5b hash:int = messages.EmojiGroups;
+ messages.getEmojiProfilePhotoGroups#21a548f3 hash:int = messages.EmojiGroups;
+ messages.getEmojiStatusGroups#2ecd56cd hash:int = messages.EmojiGroups;
+ messages.searchCustomEmoji#2c11c0d7 emoticon:string hash:long = EmojiList;
+ messages.sendBotRequestedPeer#fe38d01b peer:InputPeer msg_id:int button_id:int requested_peer:InputPeer = Updates;
+ messages.togglePeerTranslations#e47cb579 flags:# disabled:flags.0?true peer:InputPeer = Bool;
```

[`account.deleteAutoSaveExceptions`](../../method/account.deleteAutoSaveExceptions/README.md) , [`account.getAutoSaveSettings`](../../method/account.getAutoSaveSettings/README.md) , [`account.getDefaultGroupPhotoEmojis`](../../method/account.getDefaultGroupPhotoEmojis/README.md) , [`account.getDefaultProfilePhotoEmojis`](../../method/account.getDefaultProfilePhotoEmojis/README.md) , [`account.saveAutoSaveSettings`](../../method/account.saveAutoSaveSettings/README.md) , [`auth.requestFirebaseSms`](../../method/auth.requestFirebaseSms/README.md) , [`messages.getEmojiGroups`](../../method/messages.getEmojiGroups/README.md) , [`messages.getEmojiProfilePhotoGroups`](../../method/messages.getEmojiProfilePhotoGroups/README.md) , [`messages.getEmojiStatusGroups`](../../method/messages.getEmojiStatusGroups/README.md) , [`messages.searchCustomEmoji`](../../method/messages.searchCustomEmoji/README.md) , [`messages.sendBotRequestedPeer`](../../method/messages.sendBotRequestedPeer/README.md) , [`messages.togglePeerTranslations`](../../method/messages.togglePeerTranslations/README.md)

### Changed 4

```diff
- channels.createChannel#91006707 flags:# broadcast:flags.0?true megagroup:flags.1?true for_import:flags.3?true title:string about:string geo_point:flags.2?InputGeoPoint address:flags.2?string ttl_period:flags.4?int = Updates;
+ channels.createChannel#91006707 flags:# broadcast:flags.0?true megagroup:flags.1?true for_import:flags.3?true forum:flags.5?true title:string about:string geo_point:flags.2?InputGeoPoint address:flags.2?string ttl_period:flags.4?int = Updates;
- messages.translateText#24ce6dee flags:# peer:flags.0?InputPeer msg_id:flags.0?int text:flags.1?string from_lang:flags.2?string to_lang:string = messages.TranslatedText;
+ messages.translateText#63183030 flags:# peer:flags.0?InputPeer id:flags.0?Vector<int> text:flags.1?Vector<TextWithEntities> to_lang:string = messages.TranslatedText;
- photos.uploadContactProfilePhoto#b91a83bf flags:# suggest:flags.3?true save:flags.4?true user_id:InputUser file:flags.0?InputFile video:flags.1?InputFile video_start_ts:flags.2?double = photos.Photo;
+ photos.uploadContactProfilePhoto#e14c4a71 flags:# suggest:flags.3?true save:flags.4?true user_id:InputUser file:flags.0?InputFile video:flags.1?InputFile video_start_ts:flags.2?double video_emoji_markup:flags.5?VideoSize = photos.Photo;
- photos.uploadProfilePhoto#89f30f69 flags:# fallback:flags.3?true file:flags.0?InputFile video:flags.1?InputFile video_start_ts:flags.2?double = photos.Photo;
+ photos.uploadProfilePhoto#93c9a51 flags:# fallback:flags.3?true file:flags.0?InputFile video:flags.1?InputFile video_start_ts:flags.2?double video_emoji_markup:flags.4?VideoSize = photos.Photo;
```

[`channels.createChannel`](../../method/channels.createChannel/README.md) , [`messages.translateText`](../../method/messages.translateText/README.md) , [`photos.uploadContactProfilePhoto`](../../method/photos.uploadContactProfilePhoto/README.md) , [`photos.uploadProfilePhoto`](../../method/photos.uploadProfilePhoto/README.md)

## Constructors `+20 ~9 -2`

### Added 20

```diff
+ account.autoSaveSettings#4c3e069d users_settings:AutoSaveSettings chats_settings:AutoSaveSettings broadcasts_settings:AutoSaveSettings exceptions:Vector<AutoSaveException> chats:Vector<Chat> users:Vector<User> = account.AutoSaveSettings;
+ auth.sentCodeSuccess#2390fe44 authorization:auth.Authorization = auth.SentCode;
+ auth.sentCodeTypeFirebaseSms#e57b1432 flags:# nonce:flags.0?bytes receipt:flags.1?string push_timeout:flags.1?int length:int = auth.SentCodeType;
+ autoSaveException#81602d47 peer:Peer settings:AutoSaveSettings = AutoSaveException;
+ autoSaveSettings#c84834ce flags:# photos:flags.0?true videos:flags.1?true video_max_size:flags.2?long = AutoSaveSettings;
+ emojiGroup#7a9abda9 title:string icon_emoji_id:long emoticons:Vector<string> = EmojiGroup;
+ emojiList#7a1e11d1 hash:long document_id:Vector<long> = EmojiList;
+ emojiListNotModified#481eadfa = EmojiList;
+ keyboardButtonRequestPeer#d0b468c text:string button_id:int peer_type:RequestPeerType = KeyboardButton;
+ messageActionRequestedPeer#fe77345d button_id:int peer:Peer = MessageAction;
+ messages.emojiGroups#881fb94b hash:int groups:Vector<EmojiGroup> = messages.EmojiGroups;
+ messages.emojiGroupsNotModified#6fb4ad87 = messages.EmojiGroups;
+ messages.translateResult#33db32f8 result:Vector<TextWithEntities> = messages.TranslatedText;
+ requestPeerTypeBroadcast#339bef6c flags:# creator:flags.0?true has_username:flags.3?Bool user_admin_rights:flags.1?ChatAdminRights bot_admin_rights:flags.2?ChatAdminRights = RequestPeerType;
+ requestPeerTypeChat#c9f06e1b flags:# creator:flags.0?true bot_participant:flags.5?true has_username:flags.3?Bool forum:flags.4?Bool user_admin_rights:flags.1?ChatAdminRights bot_admin_rights:flags.2?ChatAdminRights = RequestPeerType;
+ requestPeerTypeUser#5f3b8a00 flags:# bot:flags.0?Bool premium:flags.1?Bool = RequestPeerType;
+ textWithEntities#751f3146 text:string entities:Vector<MessageEntity> = TextWithEntities;
+ updateAutoSaveSettings#ec05b097 = Update;
+ videoSizeEmojiMarkup#f85c413c emoji_id:long background_colors:Vector<int> = VideoSize;
+ videoSizeStickerMarkup#da082fe stickerset:InputStickerSet sticker_id:long background_colors:Vector<int> = VideoSize;
```

[`account.autoSaveSettings`](../../constructor/account.autoSaveSettings/README.md) , [`auth.sentCodeSuccess`](../../constructor/auth.sentCodeSuccess/README.md) , [`auth.sentCodeTypeFirebaseSms`](../../constructor/auth.sentCodeTypeFirebaseSms/README.md) , [`autoSaveException`](../../constructor/autoSaveException/README.md) , [`autoSaveSettings`](../../constructor/autoSaveSettings/README.md) , [`emojiGroup`](../../constructor/emojiGroup/README.md) , [`emojiList`](../../constructor/emojiList/README.md) , [`emojiListNotModified`](../../constructor/emojiListNotModified/README.md) , [`messageActionRequestedPeer`](../../constructor/messageActionRequestedPeer/README.md) , [`messages.emojiGroups`](../../constructor/messages.emojiGroups/README.md) , [`messages.emojiGroupsNotModified`](../../constructor/messages.emojiGroupsNotModified/README.md) , [`messages.translateResult`](../../constructor/messages.translateResult/README.md) , [`requestPeerTypeBroadcast`](../../constructor/requestPeerTypeBroadcast/README.md) , [`requestPeerTypeChat`](../../constructor/requestPeerTypeChat/README.md) , [`requestPeerTypeUser`](../../constructor/requestPeerTypeUser/README.md) , [`textWithEntities`](../../constructor/textWithEntities/README.md) , [`updateAutoSaveSettings`](../../constructor/updateAutoSaveSettings/README.md) , [`videoSizeEmojiMarkup`](../../constructor/videoSizeEmojiMarkup/README.md) , [`videoSizeStickerMarkup`](../../constructor/videoSizeStickerMarkup/README.md)

### Changed 9

```diff
- auth.authorization#33fb7bb8 flags:# setup_password_required:flags.1?true otherwise_relogin_days:flags.1?int tmp_sessions:flags.0?int user:User = auth.Authorization;
+ auth.authorization#2ea2c0d4 flags:# setup_password_required:flags.1?true otherwise_relogin_days:flags.1?int tmp_sessions:flags.0?int future_auth_token:flags.2?bytes user:User = auth.Authorization;
- channelFull#f2355507 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true flags2:# can_delete_channel:flags2.0?true antispam:flags2.1?true participants_hidden:flags2.2?true id:long about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?long migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?long location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer theme_emoticon:flags.27?string requests_pending:flags.28?int recent_requesters:flags.28?Vector<long> default_send_as:flags.29?Peer available_reactions:flags.30?ChatReactions = ChatFull;
+ channelFull#f2355507 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true flags2:# can_delete_channel:flags2.0?true antispam:flags2.1?true participants_hidden:flags2.2?true translations_disabled:flags2.3?true id:long about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?long migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?long location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer theme_emoticon:flags.27?string requests_pending:flags.28?int recent_requesters:flags.28?Vector<long> default_send_as:flags.29?Peer available_reactions:flags.30?ChatReactions = ChatFull;
- chatBannedRights#9f120418 flags:# view_messages:flags.0?true send_messages:flags.1?true send_media:flags.2?true send_stickers:flags.3?true send_gifs:flags.4?true send_games:flags.5?true send_inline:flags.6?true embed_links:flags.7?true send_polls:flags.8?true change_info:flags.10?true invite_users:flags.15?true pin_messages:flags.17?true manage_topics:flags.18?true until_date:int = ChatBannedRights;
+ chatBannedRights#9f120418 flags:# view_messages:flags.0?true send_messages:flags.1?true send_media:flags.2?true send_stickers:flags.3?true send_gifs:flags.4?true send_games:flags.5?true send_inline:flags.6?true embed_links:flags.7?true send_polls:flags.8?true change_info:flags.10?true invite_users:flags.15?true pin_messages:flags.17?true manage_topics:flags.18?true send_photos:flags.19?true send_videos:flags.20?true send_roundvideos:flags.21?true send_audios:flags.22?true send_voices:flags.23?true send_docs:flags.24?true send_plain:flags.25?true until_date:int = ChatBannedRights;
- chatFull#c9d31138 flags:# can_set_username:flags.7?true has_scheduled:flags.8?true id:long about:string participants:ChatParticipants chat_photo:flags.2?Photo notify_settings:PeerNotifySettings exported_invite:flags.13?ExportedChatInvite bot_info:flags.3?Vector<BotInfo> pinned_msg_id:flags.6?int folder_id:flags.11?int call:flags.12?InputGroupCall ttl_period:flags.14?int groupcall_default_join_as:flags.15?Peer theme_emoticon:flags.16?string requests_pending:flags.17?int recent_requesters:flags.17?Vector<long> available_reactions:flags.18?ChatReactions = ChatFull;
+ chatFull#c9d31138 flags:# can_set_username:flags.7?true has_scheduled:flags.8?true translations_disabled:flags.19?true id:long about:string participants:ChatParticipants chat_photo:flags.2?Photo notify_settings:PeerNotifySettings exported_invite:flags.13?ExportedChatInvite bot_info:flags.3?Vector<BotInfo> pinned_msg_id:flags.6?int folder_id:flags.11?int call:flags.12?InputGroupCall ttl_period:flags.14?int groupcall_default_join_as:flags.15?Peer theme_emoticon:flags.16?string requests_pending:flags.17?int recent_requesters:flags.17?Vector<long> available_reactions:flags.18?ChatReactions = ChatFull;
- codeSettings#8a6469c2 flags:# allow_flashcall:flags.0?true current_number:flags.1?true allow_app_hash:flags.4?true allow_missed_call:flags.5?true logout_tokens:flags.6?Vector<bytes> = CodeSettings;
+ codeSettings#ad253d78 flags:# allow_flashcall:flags.0?true current_number:flags.1?true allow_app_hash:flags.4?true allow_missed_call:flags.5?true allow_firebase:flags.7?true logout_tokens:flags.6?Vector<bytes> token:flags.8?string app_sandbox:flags.8?Bool = CodeSettings;
- inputChatUploadedPhoto#c642724e flags:# file:flags.0?InputFile video:flags.1?InputFile video_start_ts:flags.2?double = InputChatPhoto;
+ inputChatUploadedPhoto#bdcdaec0 flags:# file:flags.0?InputFile video:flags.1?InputFile video_start_ts:flags.2?double video_emoji_markup:flags.3?VideoSize = InputChatPhoto;
- inputStorePaymentPremiumSubscription#a6751e66 flags:# restore:flags.0?true = InputStorePaymentPurpose;
+ inputStorePaymentPremiumSubscription#a6751e66 flags:# restore:flags.0?true upgrade:flags.1?true = InputStorePaymentPurpose;
- premiumSubscriptionOption#b6f11ebe flags:# current:flags.1?true can_purchase_upgrade:flags.2?true months:int currency:string amount:long bot_url:string store_product:flags.0?string = PremiumSubscriptionOption;
+ premiumSubscriptionOption#5f2d1df2 flags:# current:flags.1?true can_purchase_upgrade:flags.2?true transaction:flags.3?string months:int currency:string amount:long bot_url:string store_product:flags.0?string = PremiumSubscriptionOption;
- userFull#f8d32aed flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights premium_gifts:flags.19?Vector<PremiumGiftOption> = UserFull;
+ userFull#f8d32aed flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true translations_disabled:flags.23?true id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights premium_gifts:flags.19?Vector<PremiumGiftOption> = UserFull;
```

[`auth.authorization`](../../constructor/auth.authorization/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`chatBannedRights`](../../constructor/chatBannedRights/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`codeSettings`](../../constructor/codeSettings/README.md) , [`inputChatUploadedPhoto`](../../constructor/inputChatUploadedPhoto/README.md) , [`inputStorePaymentPremiumSubscription`](../../constructor/inputStorePaymentPremiumSubscription/README.md) , [`premiumSubscriptionOption`](../../constructor/premiumSubscriptionOption/README.md) , [`userFull`](../../constructor/userFull/README.md)

### Removed 2

```diff
- messages.translateNoResult#67ca4737 = messages.TranslatedText;
- messages.translateResultText#a214f7d0 text:string = messages.TranslatedText;
```

## Types `+8`

### Added 8

[`account.AutoSaveSettings`](../../type/account.AutoSaveSettings/README.md) , [`AutoSaveException`](../../type/AutoSaveException/README.md) , [`AutoSaveSettings`](../../type/AutoSaveSettings/README.md) , [`EmojiGroup`](../../type/EmojiGroup/README.md) , [`EmojiList`](../../type/EmojiList/README.md) , [`messages.EmojiGroups`](../../type/messages.EmojiGroups/README.md) , [`RequestPeerType`](../../type/RequestPeerType/README.md) , [`TextWithEntities`](../../type/TextWithEntities/README.md)
