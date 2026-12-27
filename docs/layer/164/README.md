[Overview](../../README.md) / [Layers](../../layers.md) / Layer 164

# Layer 164

Compared with layer 163

* Date : 2023-09-22
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/d5b429e910a14592f566b01b7fc2d587e72de12a/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 163](../../layer/163/README.md)
* Next : [Layer 165](../../layer/165/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/164/](https://tl.liveproto.dev/layer/164/)

## Methods `+9 ~15 -4`

### Added 9

```diff
+ stories.applyBoost#f29d7c2b peer:InputPeer = Bool;
+ stories.canApplyBoost#db05c1bd peer:InputPeer = stories.CanApplyBoostResult;
+ stories.getAllReadPeerStories#9b5ae7f9 = Updates;
+ stories.getBoostersList#337ef980 peer:InputPeer offset:string limit:int = stories.BoostersList;
+ stories.getBoostsStatus#4c449472 peer:InputPeer = stories.BoostsStatus;
+ stories.getChatsToSend#a56a8b60 = messages.Chats;
+ stories.getPeerMaxIDs#535983c3 id:Vector<InputPeer> = Vector<int>;
+ stories.getPeerStories#2c4ada50 peer:InputPeer = stories.PeerStories;
+ stories.togglePeerStoriesHidden#bd0415c4 peer:InputPeer hidden:Bool = Bool;
```

[`stories.getAllReadPeerStories`](../../method/stories.getAllReadPeerStories/README.md) , [`stories.getChatsToSend`](../../method/stories.getChatsToSend/README.md) , [`stories.getPeerMaxIDs`](../../method/stories.getPeerMaxIDs/README.md) , [`stories.getPeerStories`](../../method/stories.getPeerStories/README.md) , [`stories.togglePeerStoriesHidden`](../../method/stories.togglePeerStoriesHidden/README.md)

### Changed 15

```diff
- stories.canSendStory#b100d45d = Bool;
+ stories.canSendStory#c7dfdfdd peer:InputPeer = Bool;
- stories.deleteStories#b5d501d7 id:Vector<int> = Vector<int>;
+ stories.deleteStories#ae59db5f peer:InputPeer id:Vector<int> = Vector<int>;
- stories.editStory#a9b91ae4 flags:# id:int media:flags.0?InputMedia media_areas:flags.3?Vector<MediaArea> caption:flags.1?string entities:flags.1?Vector<MessageEntity> privacy_rules:flags.2?Vector<InputPrivacyRule> = Updates;
+ stories.editStory#b583ba46 flags:# peer:InputPeer id:int media:flags.0?InputMedia media_areas:flags.3?Vector<MediaArea> caption:flags.1?string entities:flags.1?Vector<MessageEntity> privacy_rules:flags.2?Vector<InputPrivacyRule> = Updates;
- stories.exportStoryLink#16e443ce user_id:InputUser id:int = ExportedStoryLink;
+ stories.exportStoryLink#7b8def20 peer:InputPeer id:int = ExportedStoryLink;
- stories.getPinnedStories#b471137 user_id:InputUser offset_id:int limit:int = stories.Stories;
+ stories.getPinnedStories#5821a5dc peer:InputPeer offset_id:int limit:int = stories.Stories;
- stories.getStoriesArchive#1f5bc5d2 offset_id:int limit:int = stories.Stories;
+ stories.getStoriesArchive#b4352016 peer:InputPeer offset_id:int limit:int = stories.Stories;
- stories.getStoriesByID#6a15cf46 user_id:InputUser id:Vector<int> = stories.Stories;
+ stories.getStoriesByID#5774ca74 peer:InputPeer id:Vector<int> = stories.Stories;
- stories.getStoriesViews#9a75d6a6 id:Vector<int> = stories.StoryViews;
+ stories.getStoriesViews#28e16cc8 peer:InputPeer id:Vector<int> = stories.StoryViews;
- stories.getStoryViewsList#f95f61a4 flags:# just_contacts:flags.0?true reactions_first:flags.2?true q:flags.1?string id:int offset:string limit:int = stories.StoryViewsList;
+ stories.getStoryViewsList#7ed23c57 flags:# just_contacts:flags.0?true reactions_first:flags.2?true peer:InputPeer q:flags.1?string id:int offset:string limit:int = stories.StoryViewsList;
- stories.incrementStoryViews#22126127 user_id:InputUser id:Vector<int> = Bool;
+ stories.incrementStoryViews#b2028afb peer:InputPeer id:Vector<int> = Bool;
- stories.readStories#edc5105b user_id:InputUser max_id:int = Vector<int>;
+ stories.readStories#a556dac8 peer:InputPeer max_id:int = Vector<int>;
- stories.report#c95be06a user_id:InputUser id:Vector<int> reason:ReportReason message:string = Bool;
+ stories.report#1923fa8c peer:InputPeer id:Vector<int> reason:ReportReason message:string = Bool;
- stories.sendReaction#49aaa9b3 flags:# add_to_recent:flags.0?true user_id:InputUser story_id:int reaction:Reaction = Updates;
+ stories.sendReaction#7fd736b2 flags:# add_to_recent:flags.0?true peer:InputPeer story_id:int reaction:Reaction = Updates;
- stories.sendStory#d455fcec flags:# pinned:flags.2?true noforwards:flags.4?true media:InputMedia media_areas:flags.5?Vector<MediaArea> caption:flags.0?string entities:flags.1?Vector<MessageEntity> privacy_rules:Vector<InputPrivacyRule> random_id:long period:flags.3?int = Updates;
+ stories.sendStory#bcb73644 flags:# pinned:flags.2?true noforwards:flags.4?true peer:InputPeer media:InputMedia media_areas:flags.5?Vector<MediaArea> caption:flags.0?string entities:flags.1?Vector<MessageEntity> privacy_rules:Vector<InputPrivacyRule> random_id:long period:flags.3?int = Updates;
- stories.togglePinned#51602944 id:Vector<int> pinned:Bool = Vector<int>;
+ stories.togglePinned#9a75a1ef peer:InputPeer id:Vector<int> pinned:Bool = Vector<int>;
```

[`stories.canSendStory`](../../method/stories.canSendStory/README.md) , [`stories.deleteStories`](../../method/stories.deleteStories/README.md) , [`stories.editStory`](../../method/stories.editStory/README.md) , [`stories.exportStoryLink`](../../method/stories.exportStoryLink/README.md) , [`stories.getPinnedStories`](../../method/stories.getPinnedStories/README.md) , [`stories.getStoriesArchive`](../../method/stories.getStoriesArchive/README.md) , [`stories.getStoriesByID`](../../method/stories.getStoriesByID/README.md) , [`stories.getStoriesViews`](../../method/stories.getStoriesViews/README.md) , [`stories.getStoryViewsList`](../../method/stories.getStoryViewsList/README.md) , [`stories.incrementStoryViews`](../../method/stories.incrementStoryViews/README.md) , [`stories.readStories`](../../method/stories.readStories/README.md) , [`stories.report`](../../method/stories.report/README.md) , [`stories.sendReaction`](../../method/stories.sendReaction/README.md) , [`stories.sendStory`](../../method/stories.sendStory/README.md) , [`stories.togglePinned`](../../method/stories.togglePinned/README.md)

### Removed 4

```diff
- contacts.toggleStoriesHidden#753fb865 id:InputUser hidden:Bool = Bool;
- stories.getAllReadUserStories#729c562c = Updates;
- stories.getUserStories#96d528e0 user_id:InputUser = stories.UserStories;
- users.getStoriesMaxIDs#ca1cb9ab id:Vector<InputUser> = Vector<int>;
```

## Constructors `+8 ~15 -2`

### Added 8

```diff
+ booster#e9e6380 user_id:long expires:int = Booster;
+ mediaAreaSuggestedReaction#14455871 flags:# dark:flags.0?true flipped:flags.1?true coordinates:MediaAreaCoordinates reaction:Reaction = MediaArea;
+ peerStories#9a35e999 flags:# peer:Peer max_read_id:flags.0?int stories:Vector<StoryItem> = PeerStories;
+ stories.boostersList#f3dd3d1d flags:# count:int boosters:Vector<Booster> next_offset:flags.0?string users:Vector<User> = stories.BoostersList;
+ stories.boostsStatus#66ea1fef flags:# my_boost:flags.2?true level:int current_level_boosts:int boosts:int next_level_boosts:flags.0?int premium_audience:flags.1?StatsPercentValue = stories.BoostsStatus;
+ stories.canApplyBoostOk#c3173587 = stories.CanApplyBoostResult;
+ stories.canApplyBoostReplace#712c4655 current_boost:Peer chats:Vector<Chat> = stories.CanApplyBoostResult;
+ stories.peerStories#cae68768 stories:PeerStories chats:Vector<Chat> users:Vector<User> = stories.PeerStories;
```

[`mediaAreaSuggestedReaction`](../../constructor/mediaAreaSuggestedReaction/README.md) , [`peerStories`](../../constructor/peerStories/README.md) , [`stories.peerStories`](../../constructor/stories.peerStories/README.md)

### Changed 15

```diff
- channel#83259464 flags:# creator:flags.0?true left:flags.2?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true signatures:flags.11?true min:flags.12?true scam:flags.19?true has_link:flags.20?true has_geo:flags.21?true slowmode_enabled:flags.22?true call_active:flags.23?true call_not_empty:flags.24?true fake:flags.25?true gigagroup:flags.26?true noforwards:flags.27?true join_to_send:flags.28?true join_request:flags.29?true forum:flags.30?true flags2:# id:long access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int restriction_reason:flags.9?Vector<RestrictionReason> admin_rights:flags.14?ChatAdminRights banned_rights:flags.15?ChatBannedRights default_banned_rights:flags.18?ChatBannedRights participants_count:flags.17?int usernames:flags2.0?Vector<Username> = Chat;
+ channel#94f592db flags:# creator:flags.0?true left:flags.2?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true signatures:flags.11?true min:flags.12?true scam:flags.19?true has_link:flags.20?true has_geo:flags.21?true slowmode_enabled:flags.22?true call_active:flags.23?true call_not_empty:flags.24?true fake:flags.25?true gigagroup:flags.26?true noforwards:flags.27?true join_to_send:flags.28?true join_request:flags.29?true forum:flags.30?true flags2:# stories_hidden:flags2.1?true stories_hidden_min:flags2.2?true stories_unavailable:flags2.3?true id:long access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int restriction_reason:flags.9?Vector<RestrictionReason> admin_rights:flags.14?ChatAdminRights banned_rights:flags.15?ChatBannedRights default_banned_rights:flags.18?ChatBannedRights participants_count:flags.17?int usernames:flags2.0?Vector<Username> stories_max_id:flags2.4?int = Chat;
- channelFull#f2355507 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true flags2:# can_delete_channel:flags2.0?true antispam:flags2.1?true participants_hidden:flags2.2?true translations_disabled:flags2.3?true id:long about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?long migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?long location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer theme_emoticon:flags.27?string requests_pending:flags.28?int recent_requesters:flags.28?Vector<long> default_send_as:flags.29?Peer available_reactions:flags.30?ChatReactions = ChatFull;
+ channelFull#723027bd flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true flags2:# can_delete_channel:flags2.0?true antispam:flags2.1?true participants_hidden:flags2.2?true translations_disabled:flags2.3?true stories_pinned_available:flags2.5?true id:long about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?long migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?long location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer theme_emoticon:flags.27?string requests_pending:flags.28?int recent_requesters:flags.28?Vector<long> default_send_as:flags.29?Peer available_reactions:flags.30?ChatReactions stories:flags2.4?PeerStories = ChatFull;
- chatAdminRights#5fb224d5 flags:# change_info:flags.0?true post_messages:flags.1?true edit_messages:flags.2?true delete_messages:flags.3?true ban_users:flags.4?true invite_users:flags.5?true pin_messages:flags.7?true add_admins:flags.9?true anonymous:flags.10?true manage_call:flags.11?true other:flags.12?true manage_topics:flags.13?true = ChatAdminRights;
+ chatAdminRights#5fb224d5 flags:# change_info:flags.0?true post_messages:flags.1?true edit_messages:flags.2?true delete_messages:flags.3?true ban_users:flags.4?true invite_users:flags.5?true pin_messages:flags.7?true add_admins:flags.9?true anonymous:flags.10?true manage_call:flags.11?true other:flags.12?true manage_topics:flags.13?true post_stories:flags.14?true edit_stories:flags.15?true delete_stories:flags.16?true = ChatAdminRights;
- inputMediaStory#9a86b58f user_id:InputUser id:int = InputMedia;
+ inputMediaStory#89fdd778 peer:InputPeer id:int = InputMedia;
- invoice#3e85a91b flags:# test:flags.0?true name_requested:flags.1?true phone_requested:flags.2?true email_requested:flags.3?true shipping_address_requested:flags.4?true flexible:flags.5?true phone_to_provider:flags.6?true email_to_provider:flags.7?true recurring:flags.9?true currency:string prices:Vector<LabeledPrice> max_tip_amount:flags.8?long suggested_tip_amounts:flags.8?Vector<long> recurring_terms_url:flags.9?string = Invoice;
+ invoice#5db95a15 flags:# test:flags.0?true name_requested:flags.1?true phone_requested:flags.2?true email_requested:flags.3?true shipping_address_requested:flags.4?true flexible:flags.5?true phone_to_provider:flags.6?true email_to_provider:flags.7?true recurring:flags.9?true currency:string prices:Vector<LabeledPrice> max_tip_amount:flags.8?long suggested_tip_amounts:flags.8?Vector<long> terms_url:flags.10?string = Invoice;
- messageMediaStory#cbb20d88 flags:# via_mention:flags.1?true user_id:long id:int story:flags.0?StoryItem = MessageMedia;
+ messageMediaStory#68cb6283 flags:# via_mention:flags.1?true peer:Peer id:int story:flags.0?StoryItem = MessageMedia;
- stories.allStories#519d899e flags:# has_more:flags.0?true count:int state:string user_stories:Vector<UserStories> users:Vector<User> stealth_mode:StoriesStealthMode = stories.AllStories;
+ stories.allStories#6efc5e81 flags:# has_more:flags.0?true count:int state:string peer_stories:Vector<PeerStories> chats:Vector<Chat> users:Vector<User> stealth_mode:StoriesStealthMode = stories.AllStories;
- stories.stories#4fe57df1 count:int stories:Vector<StoryItem> users:Vector<User> = stories.Stories;
+ stories.stories#5dd8c3c8 count:int stories:Vector<StoryItem> chats:Vector<Chat> users:Vector<User> = stories.Stories;
- storyItem#44c457ce flags:# pinned:flags.5?true public:flags.7?true close_friends:flags.8?true min:flags.9?true noforwards:flags.10?true edited:flags.11?true contacts:flags.12?true selected_contacts:flags.13?true id:int date:int expire_date:int caption:flags.0?string entities:flags.1?Vector<MessageEntity> media:MessageMedia media_areas:flags.14?Vector<MediaArea> privacy:flags.2?Vector<PrivacyRule> views:flags.3?StoryViews sent_reaction:flags.15?Reaction = StoryItem;
+ storyItem#44c457ce flags:# pinned:flags.5?true public:flags.7?true close_friends:flags.8?true min:flags.9?true noforwards:flags.10?true edited:flags.11?true contacts:flags.12?true selected_contacts:flags.13?true out:flags.16?true id:int date:int expire_date:int caption:flags.0?string entities:flags.1?Vector<MessageEntity> media:MessageMedia media_areas:flags.14?Vector<MediaArea> privacy:flags.2?Vector<PrivacyRule> views:flags.3?StoryViews sent_reaction:flags.15?Reaction = StoryItem;
- storyViews#c64c0b97 flags:# has_viewers:flags.1?true views_count:int reactions_count:int recent_viewers:flags.0?Vector<long> = StoryViews;
+ storyViews#8d595cd6 flags:# has_viewers:flags.1?true views_count:int forwards_count:flags.2?int reactions:flags.3?Vector<ReactionCount> reactions_count:flags.4?int recent_viewers:flags.0?Vector<long> = StoryViews;
- updateReadStories#feb5345a user_id:long max_id:int = Update;
+ updateReadStories#f74e932b peer:Peer max_id:int = Update;
- updateSentStoryReaction#e3a73d20 user_id:long story_id:int reaction:Reaction = Update;
+ updateSentStoryReaction#7d627683 peer:Peer story_id:int reaction:Reaction = Update;
- updateStory#205a4133 user_id:long story:StoryItem = Update;
+ updateStory#75b3b798 peer:Peer story:StoryItem = Update;
- userFull#4fe1cc86 flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true translations_disabled:flags.23?true stories_pinned_available:flags.26?true blocked_my_stories_from:flags.27?true id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights premium_gifts:flags.19?Vector<PremiumGiftOption> wallpaper:flags.24?WallPaper stories:flags.25?UserStories = UserFull;
+ userFull#b9b12c6c flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true translations_disabled:flags.23?true stories_pinned_available:flags.26?true blocked_my_stories_from:flags.27?true id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights premium_gifts:flags.19?Vector<PremiumGiftOption> wallpaper:flags.24?WallPaper stories:flags.25?PeerStories = UserFull;
- webPageAttributeStory#939a4671 flags:# user_id:long id:int story:flags.0?StoryItem = WebPageAttribute;
+ webPageAttributeStory#2e94c3e7 flags:# peer:Peer id:int story:flags.0?StoryItem = WebPageAttribute;
```

[`channel`](../../constructor/channel/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`chatAdminRights`](../../constructor/chatAdminRights/README.md) , [`inputMediaStory`](../../constructor/inputMediaStory/README.md) , [`invoice`](../../constructor/invoice/README.md) , [`messageMediaStory`](../../constructor/messageMediaStory/README.md) , [`stories.allStories`](../../constructor/stories.allStories/README.md) , [`stories.stories`](../../constructor/stories.stories/README.md) , [`storyItem`](../../constructor/storyItem/README.md) , [`storyViews`](../../constructor/storyViews/README.md) , [`updateReadStories`](../../constructor/updateReadStories/README.md) , [`updateSentStoryReaction`](../../constructor/updateSentStoryReaction/README.md) , [`updateStory`](../../constructor/updateStory/README.md) , [`userFull`](../../constructor/userFull/README.md) , [`webPageAttributeStory`](../../constructor/webPageAttributeStory/README.md)

### Removed 2

```diff
- stories.userStories#37a6ff5f stories:UserStories users:Vector<User> = stories.UserStories;
- userStories#8611a200 flags:# user_id:long max_read_id:flags.0?int stories:Vector<StoryItem> = UserStories;
```

## Types `+6 -2`

### Added 6

`Booster` , `stories.BoostersList` , `stories.BoostsStatus` , `stories.CanApplyBoostResult`

[`PeerStories`](../../type/PeerStories/README.md) , [`stories.PeerStories`](../../type/stories.PeerStories/README.md)

### Removed 2

`stories.UserStories` , `UserStories`
