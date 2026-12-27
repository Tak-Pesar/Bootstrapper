[Overview](../../README.md) / [Layers](../../layers.md) / Layer 145

# Layer 145

Compared with layer 144

* Date : 2022-09-02
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/9bb2bb09b9d1f8f705456a7e8bf7ad17b8f452cd/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 144](../../layer/144/README.md)
* Next : [Layer 146](../../layer/146/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/145/](https://tl.liveproto.dev/layer/145/)

## Methods `+8 ~12 -1`

### Added 8

```diff
+ account.clearRecentEmojiStatuses#18201aae = Bool;
+ account.getDefaultEmojiStatuses#d6753386 hash:long = account.EmojiStatuses;
+ account.getRecentEmojiStatuses#f578105 hash:long = account.EmojiStatuses;
+ account.updateEmojiStatus#fbd3de6b emoji_status:EmojiStatus = Bool;
+ messages.clearRecentReactions#9dfeefb4 = Bool;
+ messages.getRecentReactions#39461db2 limit:int hash:long = messages.Reactions;
+ messages.getTopReactions#bb8125ba limit:int hash:long = messages.Reactions;
+ messages.reportReaction#3f64c076 peer:InputPeer id:int reaction_peer:InputPeer = Bool;
```

[`account.clearRecentEmojiStatuses`](../../method/account.clearRecentEmojiStatuses/README.md) , [`account.getDefaultEmojiStatuses`](../../method/account.getDefaultEmojiStatuses/README.md) , [`account.getRecentEmojiStatuses`](../../method/account.getRecentEmojiStatuses/README.md) , [`account.updateEmojiStatus`](../../method/account.updateEmojiStatus/README.md) , [`messages.clearRecentReactions`](../../method/messages.clearRecentReactions/README.md) , [`messages.getRecentReactions`](../../method/messages.getRecentReactions/README.md) , [`messages.getTopReactions`](../../method/messages.getTopReactions/README.md) , [`messages.reportReaction`](../../method/messages.reportReaction/README.md)

### Changed 12

```diff
- account.sendVerifyEmailCode#7011509f email:string = account.SentEmailCode;
+ account.sendVerifyEmailCode#98e037bb purpose:EmailVerifyPurpose email:string = account.SentEmailCode;
- account.verifyEmail#ecba39db email:string code:string = Bool;
+ account.verifyEmail#32da4cf purpose:EmailVerifyPurpose verification:EmailVerification = account.EmailVerified;
- auth.signIn#bcd51581 phone_number:string phone_code_hash:string phone_code:string = auth.Authorization;
+ auth.signIn#8d52a951 flags:# phone_number:string phone_code_hash:string phone_code:flags.0?string email_verification:flags.1?EmailVerification = auth.Authorization;
- messages.getMessageReactionsList#e0ee6b77 flags:# peer:InputPeer id:int reaction:flags.0?string offset:flags.1?string limit:int = messages.MessageReactionsList;
+ messages.getMessageReactionsList#461b3f48 flags:# peer:InputPeer id:int reaction:flags.0?Reaction offset:flags.1?string limit:int = messages.MessageReactionsList;
- messages.requestSimpleWebView#6abb2f73 flags:# bot:InputUser url:string theme_params:flags.0?DataJSON = SimpleWebViewResult;
+ messages.requestSimpleWebView#299bec8e flags:# bot:InputUser url:string theme_params:flags.0?DataJSON platform:string = SimpleWebViewResult;
- messages.requestWebView#91b15831 flags:# from_bot_menu:flags.4?true silent:flags.5?true peer:InputPeer bot:InputUser url:flags.1?string start_param:flags.3?string theme_params:flags.2?DataJSON reply_to_msg_id:flags.0?int send_as:flags.13?InputPeer = WebViewResult;
+ messages.requestWebView#fc87a53c flags:# from_bot_menu:flags.4?true silent:flags.5?true peer:InputPeer bot:InputUser url:flags.1?string start_param:flags.3?string theme_params:flags.2?DataJSON platform:string reply_to_msg_id:flags.0?int send_as:flags.13?InputPeer = WebViewResult;
- messages.sendMedia#e25ff8e0 flags:# silent:flags.5?true background:flags.6?true clear_draft:flags.7?true noforwards:flags.14?true peer:InputPeer reply_to_msg_id:flags.0?int media:InputMedia message:string random_id:long reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> schedule_date:flags.10?int send_as:flags.13?InputPeer = Updates;
+ messages.sendMedia#e25ff8e0 flags:# silent:flags.5?true background:flags.6?true clear_draft:flags.7?true noforwards:flags.14?true update_stickersets_order:flags.15?true peer:InputPeer reply_to_msg_id:flags.0?int media:InputMedia message:string random_id:long reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> schedule_date:flags.10?int send_as:flags.13?InputPeer = Updates;
- messages.sendMessage#d9d75a4 flags:# no_webpage:flags.1?true silent:flags.5?true background:flags.6?true clear_draft:flags.7?true noforwards:flags.14?true peer:InputPeer reply_to_msg_id:flags.0?int message:string random_id:long reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> schedule_date:flags.10?int send_as:flags.13?InputPeer = Updates;
+ messages.sendMessage#d9d75a4 flags:# no_webpage:flags.1?true silent:flags.5?true background:flags.6?true clear_draft:flags.7?true noforwards:flags.14?true update_stickersets_order:flags.15?true peer:InputPeer reply_to_msg_id:flags.0?int message:string random_id:long reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> schedule_date:flags.10?int send_as:flags.13?InputPeer = Updates;
- messages.sendMultiMedia#f803138f flags:# silent:flags.5?true background:flags.6?true clear_draft:flags.7?true noforwards:flags.14?true peer:InputPeer reply_to_msg_id:flags.0?int multi_media:Vector<InputSingleMedia> schedule_date:flags.10?int send_as:flags.13?InputPeer = Updates;
+ messages.sendMultiMedia#f803138f flags:# silent:flags.5?true background:flags.6?true clear_draft:flags.7?true noforwards:flags.14?true update_stickersets_order:flags.15?true peer:InputPeer reply_to_msg_id:flags.0?int multi_media:Vector<InputSingleMedia> schedule_date:flags.10?int send_as:flags.13?InputPeer = Updates;
- messages.sendReaction#25690ce4 flags:# big:flags.1?true peer:InputPeer msg_id:int reaction:flags.0?string = Updates;
+ messages.sendReaction#d30d78d4 flags:# big:flags.1?true add_to_recent:flags.2?true peer:InputPeer msg_id:int reaction:flags.0?Vector<Reaction> = Updates;
- messages.setChatAvailableReactions#14050ea6 peer:InputPeer available_reactions:Vector<string> = Updates;
+ messages.setChatAvailableReactions#feb16771 peer:InputPeer available_reactions:ChatReactions = Updates;
- messages.setDefaultReaction#d960c4d4 reaction:string = Bool;
+ messages.setDefaultReaction#4f47a016 reaction:Reaction = Bool;
```

[`account.sendVerifyEmailCode`](../../method/account.sendVerifyEmailCode/README.md) , [`account.verifyEmail`](../../method/account.verifyEmail/README.md) , [`auth.signIn`](../../method/auth.signIn/README.md) , [`messages.getMessageReactionsList`](../../method/messages.getMessageReactionsList/README.md) , [`messages.requestSimpleWebView`](../../method/messages.requestSimpleWebView/README.md) , [`messages.requestWebView`](../../method/messages.requestWebView/README.md) , [`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`messages.sendMultiMedia`](../../method/messages.sendMultiMedia/README.md) , [`messages.sendReaction`](../../method/messages.sendReaction/README.md) , [`messages.setChatAvailableReactions`](../../method/messages.setChatAvailableReactions/README.md) , [`messages.setDefaultReaction`](../../method/messages.setDefaultReaction/README.md)

### Removed 1

```diff
- payments.requestRecurringPayment#146e958d user_id:InputUser recurring_init_charge:string invoice_media:InputMedia = Updates;
```

## Constructors `+31 ~11`

### Added 31

```diff
+ account.emailVerified#2b96cd1b email:string = account.EmailVerified;
+ account.emailVerifiedLogin#e1bb0d61 email:string sent_code:auth.SentCode = account.EmailVerified;
+ account.emojiStatuses#90c467d1 hash:long statuses:Vector<EmojiStatus> = account.EmojiStatuses;
+ account.emojiStatusesNotModified#d08ce645 = account.EmojiStatuses;
+ auth.sentCodeTypeEmailCode#5a159841 flags:# apple_signin_allowed:flags.0?true google_signin_allowed:flags.1?true email_pattern:string length:int next_phone_login_date:flags.2?int = auth.SentCodeType;
+ auth.sentCodeTypeSetUpEmailRequired#a5491dea flags:# apple_signin_allowed:flags.0?true google_signin_allowed:flags.1?true = auth.SentCodeType;
+ chatReactionsAll#52928bca flags:# allow_custom:flags.0?true = ChatReactions;
+ chatReactionsNone#eafc32bc = ChatReactions;
+ chatReactionsSome#661d4037 reactions:Vector<Reaction> = ChatReactions;
+ emailVerificationApple#96d074fd token:string = EmailVerification;
+ emailVerificationCode#922e55a9 code:string = EmailVerification;
+ emailVerificationGoogle#db909ec2 token:string = EmailVerification;
+ emailVerifyPurposeLoginChange#527d22eb = EmailVerifyPurpose;
+ emailVerifyPurposeLoginSetup#4345be73 phone_number:string phone_code_hash:string = EmailVerifyPurpose;
+ emailVerifyPurposePassport#bbf51685 = EmailVerifyPurpose;
+ emojiStatus#929b619d document_id:long = EmojiStatus;
+ emojiStatusEmpty#2de11aae = EmojiStatus;
+ emojiStatusUntil#fa30a8c7 document_id:long until:int = EmojiStatus;
+ inputStickerSetEmojiDefaultStatuses#29d0f5ee = InputStickerSet;
+ inputStickerSetEmojiGenericAnimations#4c4d4ce = InputStickerSet;
+ messages.reactions#eafdf716 hash:long reactions:Vector<Reaction> = messages.Reactions;
+ messages.reactionsNotModified#b06fdbdf = messages.Reactions;
+ premiumSubscriptionOption#b6f11ebe flags:# current:flags.1?true can_purchase_upgrade:flags.2?true months:int currency:string amount:long bot_url:string store_product:flags.0?string = PremiumSubscriptionOption;
+ reactionCustomEmoji#8935fc73 document_id:long = Reaction;
+ reactionEmoji#1b2286b8 emoticon:string = Reaction;
+ reactionEmpty#79f5d419 = Reaction;
+ sendAsPeer#b81c7034 flags:# premium_required:flags.0?true peer:Peer = SendAsPeer;
+ updateMoveStickerSetToTop#86fccf85 flags:# masks:flags.0?true emojis:flags.1?true stickerset:long = Update;
+ updateRecentEmojiStatuses#30f443db = Update;
+ updateRecentReactions#6f7863f4 = Update;
+ updateUserEmojiStatus#28373599 user_id:long emoji_status:EmojiStatus = Update;
```

[`account.emailVerified`](../../constructor/account.emailVerified/README.md) , [`account.emailVerifiedLogin`](../../constructor/account.emailVerifiedLogin/README.md) , [`account.emojiStatuses`](../../constructor/account.emojiStatuses/README.md) , [`account.emojiStatusesNotModified`](../../constructor/account.emojiStatusesNotModified/README.md) , [`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md) , [`auth.sentCodeTypeSetUpEmailRequired`](../../constructor/auth.sentCodeTypeSetUpEmailRequired/README.md) , [`chatReactionsAll`](../../constructor/chatReactionsAll/README.md) , [`chatReactionsNone`](../../constructor/chatReactionsNone/README.md) , [`chatReactionsSome`](../../constructor/chatReactionsSome/README.md) , [`emailVerificationApple`](../../constructor/emailVerificationApple/README.md) , [`emailVerificationCode`](../../constructor/emailVerificationCode/README.md) , [`emailVerificationGoogle`](../../constructor/emailVerificationGoogle/README.md) , [`emailVerifyPurposeLoginChange`](../../constructor/emailVerifyPurposeLoginChange/README.md) , [`emailVerifyPurposeLoginSetup`](../../constructor/emailVerifyPurposeLoginSetup/README.md) , [`emailVerifyPurposePassport`](../../constructor/emailVerifyPurposePassport/README.md) , [`emojiStatus`](../../constructor/emojiStatus/README.md) , [`emojiStatusEmpty`](../../constructor/emojiStatusEmpty/README.md) , [`inputStickerSetEmojiDefaultStatuses`](../../constructor/inputStickerSetEmojiDefaultStatuses/README.md) , [`inputStickerSetEmojiGenericAnimations`](../../constructor/inputStickerSetEmojiGenericAnimations/README.md) , [`messages.reactions`](../../constructor/messages.reactions/README.md) , [`messages.reactionsNotModified`](../../constructor/messages.reactionsNotModified/README.md) , [`premiumSubscriptionOption`](../../constructor/premiumSubscriptionOption/README.md) , [`reactionCustomEmoji`](../../constructor/reactionCustomEmoji/README.md) , [`reactionEmoji`](../../constructor/reactionEmoji/README.md) , [`reactionEmpty`](../../constructor/reactionEmpty/README.md) , [`sendAsPeer`](../../constructor/sendAsPeer/README.md) , [`updateMoveStickerSetToTop`](../../constructor/updateMoveStickerSetToTop/README.md) , [`updateRecentEmojiStatuses`](../../constructor/updateRecentEmojiStatuses/README.md) , [`updateRecentReactions`](../../constructor/updateRecentReactions/README.md) , [`updateUserEmojiStatus`](../../constructor/updateUserEmojiStatus/README.md)

### Changed 11

```diff
- account.password#185b184f flags:# has_recovery:flags.0?true has_secure_values:flags.1?true has_password:flags.2?true current_algo:flags.2?PasswordKdfAlgo srp_B:flags.2?bytes srp_id:flags.2?long hint:flags.3?string email_unconfirmed_pattern:flags.4?string new_algo:PasswordKdfAlgo new_secure_algo:SecurePasswordKdfAlgo secure_random:bytes pending_reset_date:flags.5?int = account.Password;
+ account.password#957b50fb flags:# has_recovery:flags.0?true has_secure_values:flags.1?true has_password:flags.2?true current_algo:flags.2?PasswordKdfAlgo srp_B:flags.2?bytes srp_id:flags.2?long hint:flags.3?string email_unconfirmed_pattern:flags.4?string new_algo:PasswordKdfAlgo new_secure_algo:SecurePasswordKdfAlgo secure_random:bytes pending_reset_date:flags.5?int login_email_pattern:flags.6?string = account.Password;
- channelAdminLogEventActionChangeAvailableReactions#9cf7f76a prev_value:Vector<string> new_value:Vector<string> = ChannelAdminLogEventAction;
+ channelAdminLogEventActionChangeAvailableReactions#be4e0ef8 prev_value:ChatReactions new_value:ChatReactions = ChannelAdminLogEventAction;
- channelFull#ea68a619 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true flags2:# can_delete_channel:flags2.0?true id:long about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?long migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?long location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer theme_emoticon:flags.27?string requests_pending:flags.28?int recent_requesters:flags.28?Vector<long> default_send_as:flags.29?Peer available_reactions:flags.30?Vector<string> = ChatFull;
+ channelFull#f2355507 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true flags2:# can_delete_channel:flags2.0?true id:long about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?long migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?long location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer theme_emoticon:flags.27?string requests_pending:flags.28?int recent_requesters:flags.28?Vector<long> default_send_as:flags.29?Peer available_reactions:flags.30?ChatReactions = ChatFull;
- channels.sendAsPeers#8356cda9 peers:Vector<Peer> chats:Vector<Chat> users:Vector<User> = channels.SendAsPeers;
+ channels.sendAsPeers#f496b0c6 peers:Vector<SendAsPeer> chats:Vector<Chat> users:Vector<User> = channels.SendAsPeers;
- chatFull#d18ee226 flags:# can_set_username:flags.7?true has_scheduled:flags.8?true id:long about:string participants:ChatParticipants chat_photo:flags.2?Photo notify_settings:PeerNotifySettings exported_invite:flags.13?ExportedChatInvite bot_info:flags.3?Vector<BotInfo> pinned_msg_id:flags.6?int folder_id:flags.11?int call:flags.12?InputGroupCall ttl_period:flags.14?int groupcall_default_join_as:flags.15?Peer theme_emoticon:flags.16?string requests_pending:flags.17?int recent_requesters:flags.17?Vector<long> available_reactions:flags.18?Vector<string> = ChatFull;
+ chatFull#c9d31138 flags:# can_set_username:flags.7?true has_scheduled:flags.8?true id:long about:string participants:ChatParticipants chat_photo:flags.2?Photo notify_settings:PeerNotifySettings exported_invite:flags.13?ExportedChatInvite bot_info:flags.3?Vector<BotInfo> pinned_msg_id:flags.6?int folder_id:flags.11?int call:flags.12?InputGroupCall ttl_period:flags.14?int groupcall_default_join_as:flags.15?Peer theme_emoticon:flags.16?string requests_pending:flags.17?int recent_requesters:flags.17?Vector<long> available_reactions:flags.18?ChatReactions = ChatFull;
- config#330b4067 flags:# phonecalls_enabled:flags.1?true default_p2p_contacts:flags.3?true preload_featured_stickers:flags.4?true ignore_phone_entities:flags.5?true revoke_pm_inbox:flags.6?true blocked_mode:flags.8?true pfs_enabled:flags.13?true force_try_ipv6:flags.14?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> dc_txt_domain_name:string chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int revoke_time_limit:int revoke_pm_time_limit:int rating_e_decay:int stickers_recent_limit:int stickers_faved_limit:int channels_read_media_period:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int pinned_infolder_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string autoupdate_url_prefix:flags.7?string gif_search_username:flags.9?string venue_search_username:flags.10?string img_search_username:flags.11?string static_maps_provider:flags.12?string caption_length_max:int message_length_max:int webfile_dc_id:int suggested_lang_code:flags.2?string lang_pack_version:flags.2?int base_lang_pack_version:flags.2?int = Config;
+ config#232566ac flags:# phonecalls_enabled:flags.1?true default_p2p_contacts:flags.3?true preload_featured_stickers:flags.4?true ignore_phone_entities:flags.5?true revoke_pm_inbox:flags.6?true blocked_mode:flags.8?true pfs_enabled:flags.13?true force_try_ipv6:flags.14?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> dc_txt_domain_name:string chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int revoke_time_limit:int revoke_pm_time_limit:int rating_e_decay:int stickers_recent_limit:int stickers_faved_limit:int channels_read_media_period:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int pinned_infolder_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string autoupdate_url_prefix:flags.7?string gif_search_username:flags.9?string venue_search_username:flags.10?string img_search_username:flags.11?string static_maps_provider:flags.12?string caption_length_max:int message_length_max:int webfile_dc_id:int suggested_lang_code:flags.2?string lang_pack_version:flags.2?int base_lang_pack_version:flags.2?int reactions_default:flags.15?Reaction = Config;
- help.premiumPromo#8a4f3c29 status_text:string status_entities:Vector<MessageEntity> video_sections:Vector<string> videos:Vector<Document> currency:string monthly_amount:long users:Vector<User> = help.PremiumPromo;
+ help.premiumPromo#5334759c status_text:string status_entities:Vector<MessageEntity> video_sections:Vector<string> videos:Vector<Document> period_options:Vector<PremiumSubscriptionOption> users:Vector<User> = help.PremiumPromo;
- messagePeerReaction#51b67eff flags:# big:flags.0?true unread:flags.1?true peer_id:Peer reaction:string = MessagePeerReaction;
+ messagePeerReaction#b156fe9c flags:# big:flags.0?true unread:flags.1?true peer_id:Peer reaction:Reaction = MessagePeerReaction;
- reactionCount#6fb250d1 flags:# chosen:flags.0?true reaction:string count:int = ReactionCount;
+ reactionCount#a3d1cb80 flags:# chosen_order:flags.0?int reaction:Reaction count:int = ReactionCount;
- updateStickerSets#43ae3dec = Update;
+ updateStickerSets#31c24808 flags:# masks:flags.0?true emojis:flags.1?true = Update;
- user#3ff6ecb0 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true support:flags.23?true scam:flags.24?true apply_min_photo:flags.25?true fake:flags.26?true bot_attach_menu:flags.27?true premium:flags.28?true attach_menu_enabled:flags.29?true id:long access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?Vector<RestrictionReason> bot_inline_placeholder:flags.19?string lang_code:flags.22?string = User;
+ user#5d99adee flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true support:flags.23?true scam:flags.24?true apply_min_photo:flags.25?true fake:flags.26?true bot_attach_menu:flags.27?true premium:flags.28?true attach_menu_enabled:flags.29?true id:long access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?Vector<RestrictionReason> bot_inline_placeholder:flags.19?string lang_code:flags.22?string emoji_status:flags.30?EmojiStatus = User;
```

[`account.password`](../../constructor/account.password/README.md) , [`channelAdminLogEventActionChangeAvailableReactions`](../../constructor/channelAdminLogEventActionChangeAvailableReactions/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`channels.sendAsPeers`](../../constructor/channels.sendAsPeers/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`config`](../../constructor/config/README.md) , [`help.premiumPromo`](../../constructor/help.premiumPromo/README.md) , [`messagePeerReaction`](../../constructor/messagePeerReaction/README.md) , [`reactionCount`](../../constructor/reactionCount/README.md) , [`updateStickerSets`](../../constructor/updateStickerSets/README.md) , [`user`](../../constructor/user/README.md)

## Types `+10`

### Added 10

[`account.EmailVerified`](../../type/account.EmailVerified/README.md) , [`account.EmojiStatuses`](../../type/account.EmojiStatuses/README.md) , [`ChatReactions`](../../type/ChatReactions/README.md) , [`EmailVerification`](../../type/EmailVerification/README.md) , [`EmailVerifyPurpose`](../../type/EmailVerifyPurpose/README.md) , [`EmojiStatus`](../../type/EmojiStatus/README.md) , [`messages.Reactions`](../../type/messages.Reactions/README.md) , [`PremiumSubscriptionOption`](../../type/PremiumSubscriptionOption/README.md) , [`Reaction`](../../type/Reaction/README.md) , [`SendAsPeer`](../../type/SendAsPeer/README.md)
