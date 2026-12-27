[Overview](../../README.md) / [Layers](../../layers.md) / Layer 228

# Layer 228

Compared with layer 227

* Date : 2026-07-10
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/138b937f01a275000fb2e06b3d5b864f5b78cc81/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 227](../../layer/227/README.md)
* Next : [Layer 229](../../layer/229/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/228/](https://tl.liveproto.dev/layer/228/)

## Methods `+16 ~2`

### Added 16

```diff
+ communities.create#a63859ec flags:# hidden:flags.1?true title:string about:flags.0?string peer:InputPeer = Updates;
+ communities.getJoinedCommunities#a663e830 = messages.Chats;
+ communities.getParticipantJoinedChats#f87eabab community:InputChannel participant:InputPeer = communities.ParticipantJoinedChats;
+ communities.getPeerLinkRequests#93773344 community:InputChannel offset:string limit:int = communities.PeerLinkRequests;
+ communities.toggleAllPeerLinkRequestApproval#bfe3dd3d flags:# reject:flags.0?true community:InputChannel = Bool;
+ communities.toggleCommunityCollapsedInDialogs#d766e3ea flags:# collapsed:flags.0?true community:InputChannel = Updates;
+ communities.toggleParticipantBanned#9967ad0f flags:# unban:flags.0?true community:InputChannel participant:InputPeer = Bool;
+ communities.togglePeerLink#736dcfea flags:# visible:flags.0?true hidden:flags.1?true deleted:flags.2?true community:InputChannel peer:InputPeer = Bool;
+ communities.togglePeerLinkRequestApproval#8c8219a8 flags:# reject:flags.0?true community:InputChannel peer:InputPeer = Bool;
+ ephemeral.deleteMessage#a3c0d511 peer:InputPeer receiver_id:InputUser id:int = Bool;
+ ephemeral.getCallbackAnswer#3fa464c8 flags:# peer:InputPeer id:int data:flags.1?bytes = messages.BotCallbackAnswer;
+ ephemeral.reportMessage#8704f2bf peer:InputPeer id:int option:bytes message:string = ReportResult;
+ ephemeral.sendMessage#68cbd09f flags:# peer:InputPeer receiver_id:InputUser query_id:flags.0?long message:string entities:flags.1?Vector<MessageEntity> media:flags.2?InputMedia reply_markup:flags.3?ReplyMarkup rich_message:flags.4?InputRichMessage random_id:long reply_to:flags.5?InputReplyTo = Updates;
+ messages.composeRichMessageWithAI#8d7ae6af flags:# proofread:flags.0?true emojify:flags.3?true text:flags.4?InputRichMessage translate_to_lang:flags.1?string tone:flags.2?InputAiComposeTone = messages.ComposedRichMessageWithAI;
+ messages.requestChatJoinWebView#ba9ee679 flags:# query_id:long theme_params:flags.0?DataJSON platform:string = WebViewResult;
+ messages.translateRichMessage#1a542004 flags:# peer:flags.0?InputPeer id:flags.0?Vector<int> text:flags.1?Vector<InputRichMessage> to_lang:string tone:flags.2?string = messages.TranslatedRichMessage;
```

[`communities.create`](../../method/communities.create/README.md) , [`communities.getJoinedCommunities`](../../method/communities.getJoinedCommunities/README.md) , [`communities.getParticipantJoinedChats`](../../method/communities.getParticipantJoinedChats/README.md) , [`communities.getPeerLinkRequests`](../../method/communities.getPeerLinkRequests/README.md) , [`communities.toggleAllPeerLinkRequestApproval`](../../method/communities.toggleAllPeerLinkRequestApproval/README.md) , [`communities.toggleCommunityCollapsedInDialogs`](../../method/communities.toggleCommunityCollapsedInDialogs/README.md) , [`communities.toggleParticipantBanned`](../../method/communities.toggleParticipantBanned/README.md) , [`communities.togglePeerLink`](../../method/communities.togglePeerLink/README.md) , [`communities.togglePeerLinkRequestApproval`](../../method/communities.togglePeerLinkRequestApproval/README.md) , [`ephemeral.deleteMessage`](../../method/ephemeral.deleteMessage/README.md) , [`ephemeral.getCallbackAnswer`](../../method/ephemeral.getCallbackAnswer/README.md) , [`ephemeral.reportMessage`](../../method/ephemeral.reportMessage/README.md) , [`ephemeral.sendMessage`](../../method/ephemeral.sendMessage/README.md) , [`messages.composeRichMessageWithAI`](../../method/messages.composeRichMessageWithAI/README.md) , [`messages.requestChatJoinWebView`](../../method/messages.requestChatJoinWebView/README.md) , [`messages.translateRichMessage`](../../method/messages.translateRichMessage/README.md)

### Changed 2

```diff
- channels.getAdminedPublicChannels#f8b036af flags:# by_location:flags.0?true check_limit:flags.1?true for_personal:flags.2?true = messages.Chats;
+ channels.getAdminedPublicChannels#f8b036af flags:# by_location:flags.0?true check_limit:flags.1?true for_personal:flags.2?true for_community_peer:flags.3?true = messages.Chats;
- messages.searchGlobal#4bc6589a flags:# broadcasts_only:flags.1?true groups_only:flags.2?true users_only:flags.3?true folder_id:flags.0?int q:string filter:MessagesFilter min_date:int max_date:int offset_rate:int offset_peer:InputPeer offset_id:int limit:int = messages.Messages;
+ messages.searchGlobal#6126a43c flags:# broadcasts_only:flags.1?true groups_only:flags.2?true users_only:flags.3?true folder_id:flags.0?int community:flags.4?InputChannel q:string filter:MessagesFilter min_date:int max_date:int offset_rate:int offset_peer:InputPeer offset_id:int limit:int = messages.Messages;
```

[`channels.getAdminedPublicChannels`](../../method/channels.getAdminedPublicChannels/README.md) , [`messages.searchGlobal`](../../method/messages.searchGlobal/README.md)

## Constructors `+23 ~6`

### Added 23

```diff
+ communities.participantJoinedChats#8d78512a creator_chat_ids:Vector<long> joined_chat_ids:Vector<long> chats:Vector<Chat> users:Vector<User> = communities.ParticipantJoinedChats;
+ communities.peerLinkRequests#2244afad flags:# total_count:int requests:Vector<CommunityPeerRequest> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = communities.PeerLinkRequests;
+ community#65efe954 flags:# creator:flags.0?true left:flags.2?true min:flags.12?true flags2:# collapsed_in_dialogs:flags2.20?true id:long access_hash:flags.13?long title:string photo:ChatPhoto date:int admin_rights:flags.14?ChatAdminRights default_banned_rights:flags.18?ChatBannedRights = Chat;
+ communityForbidden#fd3cdab8 flags:# id:long access_hash:flags.13?long title:string = Chat;
+ communityFull#cbb7a507 flags:# id:long about:string chat_photo:Photo linked_peers:Vector<CommunityPeer> admins_count:flags.1?int kicked_count:flags.2?int peer_link_requests_pending:flags.0?int = ChatFull;
+ communityPeer#76141ebd flags:# can_view_history:flags.2?true visible:flags.0?Bool peer:Peer = CommunityPeer;
+ communityPeerRequest#7beafa85 flags:# visible:flags.0?true peer:Peer requested_by:long date:int = CommunityPeerRequest;
+ dialogCommunity#f78a0973 flags:# pinned:flags.2?true community_id:long notify_settings:PeerNotifySettings = Dialog;
+ dialogPeerCommunity#2f65c8e4 community_id:long = DialogPeer;
+ ephemeralMessage#d9c6dc1a flags:# out:flags.0?true id:int from_id:Peer peer_id:Peer receiver_id:long top_msg_id:flags.1?int date:int message:string entities:flags.2?Vector<MessageEntity> media:flags.3?MessageMedia reply_markup:flags.4?ReplyMarkup reply_to:flags.6?MessageReplyHeader = EphemeralMessage;
+ inputAiComposeToneSingleUse#e0c35af custom_prompt:string = InputAiComposeTone;
+ inputDialogPeerCommunity#69ef72c4 community:InputChannel = InputDialogPeer;
+ inputNotifyCommunity#27bb1adc community:InputChannel = InputNotifyPeer;
+ inputReplyToEphemeralMessage#4119b95e id:int = InputReplyTo;
+ messageActionChangeCommunity#5d20bae8 flags:# community_id:flags.0?long = MessageAction;
+ messages.composedRichMessageWithAI#4c4537c8 result:RichMessage = messages.ComposedRichMessageWithAI;
+ messages.translatedRichMessage#4203998f result:Vector<RichMessage> = messages.TranslatedRichMessage;
+ notifyCommunity#be376999 community_id:long = NotifyPeer;
+ textDiff#9686cb50 text:RichText old_text:RichText = RichText;
+ updateBotStarsSubscription#6c0d8e23 flags:# canceled:flags.0?true payment_failed:flags.1?true restored:flags.2?true user_id:long payload:bytes qts:int = Update;
+ updateDeleteEphemeralMessages#56dbfcf8 peer:Peer ids:Vector<int> = Update;
+ updateEditEphemeralMessage#4bbb8f01 message:EphemeralMessage = Update;
+ updateNewEphemeralMessage#20bcbba1 message:EphemeralMessage = Update;
```

[`communities.participantJoinedChats`](../../constructor/communities.participantJoinedChats/README.md) , [`communities.peerLinkRequests`](../../constructor/communities.peerLinkRequests/README.md) , [`community`](../../constructor/community/README.md) , [`communityForbidden`](../../constructor/communityForbidden/README.md) , [`communityFull`](../../constructor/communityFull/README.md) , [`communityPeer`](../../constructor/communityPeer/README.md) , [`communityPeerRequest`](../../constructor/communityPeerRequest/README.md) , [`dialogCommunity`](../../constructor/dialogCommunity/README.md) , [`dialogPeerCommunity`](../../constructor/dialogPeerCommunity/README.md) , [`ephemeralMessage`](../../constructor/ephemeralMessage/README.md) , [`inputAiComposeToneSingleUse`](../../constructor/inputAiComposeToneSingleUse/README.md) , [`inputDialogPeerCommunity`](../../constructor/inputDialogPeerCommunity/README.md) , [`inputNotifyCommunity`](../../constructor/inputNotifyCommunity/README.md) , [`inputReplyToEphemeralMessage`](../../constructor/inputReplyToEphemeralMessage/README.md) , [`messageActionChangeCommunity`](../../constructor/messageActionChangeCommunity/README.md) , [`messages.composedRichMessageWithAI`](../../constructor/messages.composedRichMessageWithAI/README.md) , [`messages.translatedRichMessage`](../../constructor/messages.translatedRichMessage/README.md) , [`notifyCommunity`](../../constructor/notifyCommunity/README.md) , [`textDiff`](../../constructor/textDiff/README.md) , [`updateBotStarsSubscription`](../../constructor/updateBotStarsSubscription/README.md) , [`updateDeleteEphemeralMessages`](../../constructor/updateDeleteEphemeralMessages/README.md) , [`updateEditEphemeralMessage`](../../constructor/updateEditEphemeralMessage/README.md) , [`updateNewEphemeralMessage`](../../constructor/updateNewEphemeralMessage/README.md)

### Changed 6

```diff
- botCommand#c27ac8c7 command:string description:string = BotCommand;
+ botCommand#9852d6d2 flags:# ephemeral:flags.0?true command:string description:string = BotCommand;
- channel#1c32b11c flags:# creator:flags.0?true left:flags.2?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true signatures:flags.11?true min:flags.12?true scam:flags.19?true has_link:flags.20?true has_geo:flags.21?true slowmode_enabled:flags.22?true call_active:flags.23?true call_not_empty:flags.24?true fake:flags.25?true gigagroup:flags.26?true noforwards:flags.27?true join_to_send:flags.28?true join_request:flags.29?true forum:flags.30?true flags2:# stories_hidden:flags2.1?true stories_hidden_min:flags2.2?true stories_unavailable:flags2.3?true signature_profiles:flags2.12?true autotranslation:flags2.15?true broadcast_messages_allowed:flags2.16?true monoforum:flags2.17?true forum_tabs:flags2.19?true id:long access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int restriction_reason:flags.9?Vector<RestrictionReason> admin_rights:flags.14?ChatAdminRights banned_rights:flags.15?ChatBannedRights default_banned_rights:flags.18?ChatBannedRights participants_count:flags.17?int usernames:flags2.0?Vector<Username> stories_max_id:flags2.4?RecentStory color:flags2.7?PeerColor profile_color:flags2.8?PeerColor emoji_status:flags2.9?EmojiStatus level:flags2.10?int subscription_until_date:flags2.11?int bot_verification_icon:flags2.13?long send_paid_messages_stars:flags2.14?long linked_monoforum_id:flags2.18?long = Chat;
+ channel#d49f34c6 flags:# creator:flags.0?true left:flags.2?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true signatures:flags.11?true min:flags.12?true scam:flags.19?true has_link:flags.20?true has_geo:flags.21?true slowmode_enabled:flags.22?true call_active:flags.23?true call_not_empty:flags.24?true fake:flags.25?true gigagroup:flags.26?true noforwards:flags.27?true join_to_send:flags.28?true join_request:flags.29?true forum:flags.30?true flags2:# stories_hidden:flags2.1?true stories_hidden_min:flags2.2?true stories_unavailable:flags2.3?true signature_profiles:flags2.12?true autotranslation:flags2.15?true broadcast_messages_allowed:flags2.16?true monoforum:flags2.17?true forum_tabs:flags2.19?true id:long access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int restriction_reason:flags.9?Vector<RestrictionReason> admin_rights:flags.14?ChatAdminRights banned_rights:flags.15?ChatBannedRights default_banned_rights:flags.18?ChatBannedRights participants_count:flags.17?int usernames:flags2.0?Vector<Username> stories_max_id:flags2.4?RecentStory color:flags2.7?PeerColor profile_color:flags2.8?PeerColor emoji_status:flags2.9?EmojiStatus level:flags2.10?int subscription_until_date:flags2.11?int bot_verification_icon:flags2.13?long send_paid_messages_stars:flags2.14?long linked_monoforum_id:flags2.18?long linked_community_id:flags2.20?long = Chat;
- chatAdminRights#5fb224d5 flags:# change_info:flags.0?true post_messages:flags.1?true edit_messages:flags.2?true delete_messages:flags.3?true ban_users:flags.4?true invite_users:flags.5?true pin_messages:flags.7?true add_admins:flags.9?true anonymous:flags.10?true manage_call:flags.11?true other:flags.12?true manage_topics:flags.13?true post_stories:flags.14?true edit_stories:flags.15?true delete_stories:flags.16?true manage_direct_messages:flags.17?true manage_ranks:flags.18?true = ChatAdminRights;
+ chatAdminRights#5fb224d5 flags:# change_info:flags.0?true post_messages:flags.1?true edit_messages:flags.2?true delete_messages:flags.3?true ban_users:flags.4?true invite_users:flags.5?true pin_messages:flags.7?true add_admins:flags.9?true anonymous:flags.10?true manage_call:flags.11?true other:flags.12?true manage_topics:flags.13?true post_stories:flags.14?true edit_stories:flags.15?true delete_stories:flags.16?true manage_direct_messages:flags.17?true manage_ranks:flags.18?true manage_linked_peers:flags.19?true = ChatAdminRights;
- chatBannedRights#9f120418 flags:# view_messages:flags.0?true send_messages:flags.1?true send_media:flags.2?true send_stickers:flags.3?true send_gifs:flags.4?true send_games:flags.5?true send_inline:flags.6?true embed_links:flags.7?true send_polls:flags.8?true change_info:flags.10?true invite_users:flags.15?true pin_messages:flags.17?true manage_topics:flags.18?true send_photos:flags.19?true send_videos:flags.20?true send_roundvideos:flags.21?true send_audios:flags.22?true send_voices:flags.23?true send_docs:flags.24?true send_plain:flags.25?true edit_rank:flags.26?true send_reactions:flags.27?true until_date:int = ChatBannedRights;
+ chatBannedRights#9f120418 flags:# view_messages:flags.0?true send_messages:flags.1?true send_media:flags.2?true send_stickers:flags.3?true send_gifs:flags.4?true send_games:flags.5?true send_inline:flags.6?true embed_links:flags.7?true send_polls:flags.8?true change_info:flags.10?true invite_users:flags.15?true pin_messages:flags.17?true manage_topics:flags.18?true send_photos:flags.19?true send_videos:flags.20?true send_roundvideos:flags.21?true send_audios:flags.22?true send_voices:flags.23?true send_docs:flags.24?true send_plain:flags.25?true edit_rank:flags.26?true send_reactions:flags.27?true manage_linked_peers:flags.28?true until_date:int = ChatBannedRights;
- messages.chatInviteJoinResultWebView#2f51c337 bot_id:long webview:WebViewResult users:Vector<User> = messages.ChatInviteJoinResult;
+ messages.chatInviteJoinResultWebView#61ca29d3 bot_id:long query_id:long users:Vector<User> = messages.ChatInviteJoinResult;
- user#31774388 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true support:flags.23?true scam:flags.24?true apply_min_photo:flags.25?true fake:flags.26?true bot_attach_menu:flags.27?true premium:flags.28?true attach_menu_enabled:flags.29?true flags2:# bot_can_edit:flags2.1?true close_friend:flags2.2?true stories_hidden:flags2.3?true stories_unavailable:flags2.4?true contact_require_premium:flags2.10?true bot_business:flags2.11?true bot_has_main_app:flags2.13?true bot_forum_view:flags2.16?true bot_forum_can_manage_topics:flags2.17?true bot_can_manage_bots:flags2.18?true bot_guestchat:flags2.19?true bot_guard:flags2.20?true id:long access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?Vector<RestrictionReason> bot_inline_placeholder:flags.19?string lang_code:flags.22?string emoji_status:flags.30?EmojiStatus usernames:flags2.0?Vector<Username> stories_max_id:flags2.5?RecentStory color:flags2.8?PeerColor profile_color:flags2.9?PeerColor bot_active_users:flags2.12?int bot_verification_icon:flags2.14?long send_paid_messages_stars:flags2.15?long = User;
+ user#b1b8cc83 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true support:flags.23?true scam:flags.24?true apply_min_photo:flags.25?true fake:flags.26?true bot_attach_menu:flags.27?true premium:flags.28?true attach_menu_enabled:flags.29?true flags2:# bot_can_edit:flags2.1?true close_friend:flags2.2?true stories_hidden:flags2.3?true stories_unavailable:flags2.4?true contact_require_premium:flags2.10?true bot_business:flags2.11?true bot_has_main_app:flags2.13?true bot_forum_view:flags2.16?true bot_forum_can_manage_topics:flags2.17?true bot_can_manage_bots:flags2.18?true bot_guestchat:flags2.19?true bot_guard:flags2.20?true id:long access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?Vector<RestrictionReason> bot_inline_placeholder:flags.19?string lang_code:flags.22?string emoji_status:flags.30?EmojiStatus usernames:flags2.0?Vector<Username> stories_max_id:flags2.5?RecentStory color:flags2.8?PeerColor profile_color:flags2.9?PeerColor bot_active_users:flags2.12?int bot_verification_icon:flags2.14?long send_paid_messages_stars:flags2.15?long linked_community_id:flags2.21?long = User;
```

[`botCommand`](../../constructor/botCommand/README.md) , [`channel`](../../constructor/channel/README.md) , [`chatAdminRights`](../../constructor/chatAdminRights/README.md) , [`chatBannedRights`](../../constructor/chatBannedRights/README.md) , [`messages.chatInviteJoinResultWebView`](../../constructor/messages.chatInviteJoinResultWebView/README.md) , [`user`](../../constructor/user/README.md)

## Types `+7`

### Added 7

[`communities.ParticipantJoinedChats`](../../type/communities.ParticipantJoinedChats/README.md) , [`communities.PeerLinkRequests`](../../type/communities.PeerLinkRequests/README.md) , [`CommunityPeer`](../../type/CommunityPeer/README.md) , [`CommunityPeerRequest`](../../type/CommunityPeerRequest/README.md) , [`EphemeralMessage`](../../type/EphemeralMessage/README.md) , [`messages.ComposedRichMessageWithAI`](../../type/messages.ComposedRichMessageWithAI/README.md) , [`messages.TranslatedRichMessage`](../../type/messages.TranslatedRichMessage/README.md)
