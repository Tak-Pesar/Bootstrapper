[Overview](../../README.md) / [Layers](../../layers.md) / Layer 176

# Layer 176

Compared with layer 175

* Date : 2024-03-08
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/d5e920e45ae1782e39e9ff4b9c15ba1c0acbfad9/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 175](../../layer/175/README.md)
* Next : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/176/](https://tl.liveproto.dev/layer/176/)

## Methods `+16 ~7`

### Added 16

```diff
+ account.getConnectedBots#4ea4c80f = account.ConnectedBots;
+ account.updateBusinessAwayMessage#a26a7fa5 flags:# message:flags.0?InputBusinessAwayMessage = Bool;
+ account.updateBusinessGreetingMessage#66cdafc4 flags:# message:flags.0?InputBusinessGreetingMessage = Bool;
+ account.updateBusinessLocation#9e6b131a flags:# geo_point:flags.1?InputGeoPoint address:flags.0?string = Bool;
+ account.updateBusinessWorkHours#4b00e066 flags:# business_work_hours:flags.0?BusinessWorkHours = Bool;
+ account.updateConnectedBot#9c2d527d flags:# can_reply:flags.0?true deleted:flags.1?true bot:InputUser recipients:InputBusinessRecipients = Updates;
+ help.getTimezonesList#49b30240 hash:int = help.TimezonesList;
+ messages.checkQuickReplyShortcut#f1d0fbd3 shortcut:string = Bool;
+ messages.deleteQuickReplyMessages#e105e910 shortcut_id:int id:Vector<int> = Updates;
+ messages.deleteQuickReplyShortcut#3cc04740 shortcut_id:int = Bool;
+ messages.editQuickReplyShortcut#5c003cef shortcut_id:int shortcut:string = Bool;
+ messages.getQuickReplies#d483f2a8 hash:long = messages.QuickReplies;
+ messages.getQuickReplyMessages#94a495c3 flags:# shortcut_id:int id:flags.0?Vector<int> hash:long = messages.Messages;
+ messages.reorderQuickReplies#60331907 order:Vector<int> = Bool;
+ messages.sendQuickReplyMessages#33153ad4 peer:InputPeer shortcut_id:int = Updates;
+ messages.toggleDialogFilterTags#fd2dda49 enabled:Bool = Bool;
```

[`account.getConnectedBots`](../../method/account.getConnectedBots/README.md) , [`account.updateBusinessAwayMessage`](../../method/account.updateBusinessAwayMessage/README.md) , [`account.updateBusinessGreetingMessage`](../../method/account.updateBusinessGreetingMessage/README.md) , [`account.updateBusinessLocation`](../../method/account.updateBusinessLocation/README.md) , [`account.updateBusinessWorkHours`](../../method/account.updateBusinessWorkHours/README.md) , [`account.updateConnectedBot`](../../method/account.updateConnectedBot/README.md) , [`help.getTimezonesList`](../../method/help.getTimezonesList/README.md) , [`messages.checkQuickReplyShortcut`](../../method/messages.checkQuickReplyShortcut/README.md) , [`messages.deleteQuickReplyMessages`](../../method/messages.deleteQuickReplyMessages/README.md) , [`messages.deleteQuickReplyShortcut`](../../method/messages.deleteQuickReplyShortcut/README.md) , [`messages.editQuickReplyShortcut`](../../method/messages.editQuickReplyShortcut/README.md) , [`messages.getQuickReplies`](../../method/messages.getQuickReplies/README.md) , [`messages.getQuickReplyMessages`](../../method/messages.getQuickReplyMessages/README.md) , [`messages.reorderQuickReplies`](../../method/messages.reorderQuickReplies/README.md) , [`messages.sendQuickReplyMessages`](../../method/messages.sendQuickReplyMessages/README.md) , [`messages.toggleDialogFilterTags`](../../method/messages.toggleDialogFilterTags/README.md)

### Changed 7

```diff
- messages.editMessage#48f71778 flags:# no_webpage:flags.1?true invert_media:flags.16?true peer:InputPeer id:int message:flags.11?string media:flags.14?InputMedia reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> schedule_date:flags.15?int = Updates;
+ messages.editMessage#dfd14005 flags:# no_webpage:flags.1?true invert_media:flags.16?true peer:InputPeer id:int message:flags.11?string media:flags.14?InputMedia reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> schedule_date:flags.15?int quick_reply_shortcut_id:flags.17?int = Updates;
- messages.forwardMessages#c661bbc4 flags:# silent:flags.5?true background:flags.6?true with_my_score:flags.8?true drop_author:flags.11?true drop_media_captions:flags.12?true noforwards:flags.14?true from_peer:InputPeer id:Vector<int> random_id:Vector<long> to_peer:InputPeer top_msg_id:flags.9?int schedule_date:flags.10?int send_as:flags.13?InputPeer = Updates;
+ messages.forwardMessages#d5039208 flags:# silent:flags.5?true background:flags.6?true with_my_score:flags.8?true drop_author:flags.11?true drop_media_captions:flags.12?true noforwards:flags.14?true from_peer:InputPeer id:Vector<int> random_id:Vector<long> to_peer:InputPeer top_msg_id:flags.9?int schedule_date:flags.10?int send_as:flags.13?InputPeer quick_reply_shortcut:flags.17?InputQuickReplyShortcut = Updates;
- messages.getDialogFilters#f19ed96d = Vector<DialogFilter>;
+ messages.getDialogFilters#efd48c89 = messages.DialogFilters;
- messages.sendInlineBotResult#f7bc68ba flags:# silent:flags.5?true background:flags.6?true clear_draft:flags.7?true hide_via:flags.11?true peer:InputPeer reply_to:flags.0?InputReplyTo random_id:long query_id:long id:string schedule_date:flags.10?int send_as:flags.13?InputPeer = Updates;
+ messages.sendInlineBotResult#3ebee86a flags:# silent:flags.5?true background:flags.6?true clear_draft:flags.7?true hide_via:flags.11?true peer:InputPeer reply_to:flags.0?InputReplyTo random_id:long query_id:long id:string schedule_date:flags.10?int send_as:flags.13?InputPeer quick_reply_shortcut:flags.17?InputQuickReplyShortcut = Updates;
- messages.sendMedia#72ccc23d flags:# silent:flags.5?true background:flags.6?true clear_draft:flags.7?true noforwards:flags.14?true update_stickersets_order:flags.15?true invert_media:flags.16?true peer:InputPeer reply_to:flags.0?InputReplyTo media:InputMedia message:string random_id:long reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> schedule_date:flags.10?int send_as:flags.13?InputPeer = Updates;
+ messages.sendMedia#7bd66041 flags:# silent:flags.5?true background:flags.6?true clear_draft:flags.7?true noforwards:flags.14?true update_stickersets_order:flags.15?true invert_media:flags.16?true peer:InputPeer reply_to:flags.0?InputReplyTo media:InputMedia message:string random_id:long reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> schedule_date:flags.10?int send_as:flags.13?InputPeer quick_reply_shortcut:flags.17?InputQuickReplyShortcut = Updates;
- messages.sendMessage#280d096f flags:# no_webpage:flags.1?true silent:flags.5?true background:flags.6?true clear_draft:flags.7?true noforwards:flags.14?true update_stickersets_order:flags.15?true invert_media:flags.16?true peer:InputPeer reply_to:flags.0?InputReplyTo message:string random_id:long reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> schedule_date:flags.10?int send_as:flags.13?InputPeer = Updates;
+ messages.sendMessage#dff8042c flags:# no_webpage:flags.1?true silent:flags.5?true background:flags.6?true clear_draft:flags.7?true noforwards:flags.14?true update_stickersets_order:flags.15?true invert_media:flags.16?true peer:InputPeer reply_to:flags.0?InputReplyTo message:string random_id:long reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> schedule_date:flags.10?int send_as:flags.13?InputPeer quick_reply_shortcut:flags.17?InputQuickReplyShortcut = Updates;
- messages.sendMultiMedia#456e8987 flags:# silent:flags.5?true background:flags.6?true clear_draft:flags.7?true noforwards:flags.14?true update_stickersets_order:flags.15?true invert_media:flags.16?true peer:InputPeer reply_to:flags.0?InputReplyTo multi_media:Vector<InputSingleMedia> schedule_date:flags.10?int send_as:flags.13?InputPeer = Updates;
+ messages.sendMultiMedia#c964709 flags:# silent:flags.5?true background:flags.6?true clear_draft:flags.7?true noforwards:flags.14?true update_stickersets_order:flags.15?true invert_media:flags.16?true peer:InputPeer reply_to:flags.0?InputReplyTo multi_media:Vector<InputSingleMedia> schedule_date:flags.10?int send_as:flags.13?InputPeer quick_reply_shortcut:flags.17?InputQuickReplyShortcut = Updates;
```

[`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getDialogFilters`](../../method/messages.getDialogFilters/README.md) , [`messages.sendInlineBotResult`](../../method/messages.sendInlineBotResult/README.md) , [`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`messages.sendMultiMedia`](../../method/messages.sendMultiMedia/README.md)

## Constructors `+28 ~4`

### Added 28

```diff
+ account.connectedBots#17d7f87b connected_bots:Vector<ConnectedBot> users:Vector<User> = account.ConnectedBots;
+ businessAwayMessage#ef156a5c flags:# offline_only:flags.0?true shortcut_id:int schedule:BusinessAwayMessageSchedule recipients:BusinessRecipients = BusinessAwayMessage;
+ businessAwayMessageScheduleAlways#c9b9e2b9 = BusinessAwayMessageSchedule;
+ businessAwayMessageScheduleCustom#cc4d9ecc start_date:int end_date:int = BusinessAwayMessageSchedule;
+ businessAwayMessageScheduleOutsideWorkHours#c3f2f501 = BusinessAwayMessageSchedule;
+ businessGreetingMessage#e519abab shortcut_id:int recipients:BusinessRecipients no_activity_days:int = BusinessGreetingMessage;
+ businessLocation#ac5c1af7 flags:# geo_point:flags.0?GeoPoint address:string = BusinessLocation;
+ businessRecipients#21108ff7 flags:# existing_chats:flags.0?true new_chats:flags.1?true contacts:flags.2?true non_contacts:flags.3?true exclude_selected:flags.5?true users:flags.4?Vector<long> = BusinessRecipients;
+ businessWeeklyOpen#120b1ab9 start_minute:int end_minute:int = BusinessWeeklyOpen;
+ businessWorkHours#8c92b098 flags:# open_now:flags.0?true timezone_id:string weekly_open:Vector<BusinessWeeklyOpen> = BusinessWorkHours;
+ connectedBot#e7e999e7 flags:# can_reply:flags.0?true bot_id:long recipients:BusinessRecipients = ConnectedBot;
+ help.timezonesList#7b74ed71 timezones:Vector<Timezone> hash:int = help.TimezonesList;
+ help.timezonesListNotModified#970708cc = help.TimezonesList;
+ inputBusinessAwayMessage#832175e0 flags:# offline_only:flags.0?true shortcut_id:int schedule:BusinessAwayMessageSchedule recipients:InputBusinessRecipients = InputBusinessAwayMessage;
+ inputBusinessGreetingMessage#194cb3b shortcut_id:int recipients:InputBusinessRecipients no_activity_days:int = InputBusinessGreetingMessage;
+ inputBusinessRecipients#6f8b32aa flags:# existing_chats:flags.0?true new_chats:flags.1?true contacts:flags.2?true non_contacts:flags.3?true exclude_selected:flags.5?true users:flags.4?Vector<InputUser> = InputBusinessRecipients;
+ inputQuickReplyShortcut#24596d41 shortcut:string = InputQuickReplyShortcut;
+ inputQuickReplyShortcutId#1190cf1 shortcut_id:int = InputQuickReplyShortcut;
+ messages.dialogFilters#2ad93719 flags:# tags_enabled:flags.0?true filters:Vector<DialogFilter> = messages.DialogFilters;
+ messages.quickReplies#c68d6695 quick_replies:Vector<QuickReply> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.QuickReplies;
+ messages.quickRepliesNotModified#5f91eb5b = messages.QuickReplies;
+ quickReply#697102b shortcut_id:int shortcut:string top_message:int count:int = QuickReply;
+ timezone#ff9289f5 id:string name:string utc_offset:int = Timezone;
+ updateDeleteQuickReply#53e6f1ec shortcut_id:int = Update;
+ updateDeleteQuickReplyMessages#566fe7cd shortcut_id:int messages:Vector<int> = Update;
+ updateNewQuickReply#f53da717 quick_reply:QuickReply = Update;
+ updateQuickReplies#f9470ab2 quick_replies:Vector<QuickReply> = Update;
+ updateQuickReplyMessage#3e050d0f message:Message = Update;
```

[`account.connectedBots`](../../constructor/account.connectedBots/README.md) , [`businessAwayMessage`](../../constructor/businessAwayMessage/README.md) , [`businessAwayMessageScheduleAlways`](../../constructor/businessAwayMessageScheduleAlways/README.md) , [`businessAwayMessageScheduleCustom`](../../constructor/businessAwayMessageScheduleCustom/README.md) , [`businessAwayMessageScheduleOutsideWorkHours`](../../constructor/businessAwayMessageScheduleOutsideWorkHours/README.md) , [`businessGreetingMessage`](../../constructor/businessGreetingMessage/README.md) , [`businessLocation`](../../constructor/businessLocation/README.md) , [`businessRecipients`](../../constructor/businessRecipients/README.md) , [`businessWeeklyOpen`](../../constructor/businessWeeklyOpen/README.md) , [`businessWorkHours`](../../constructor/businessWorkHours/README.md) , [`connectedBot`](../../constructor/connectedBot/README.md) , [`help.timezonesList`](../../constructor/help.timezonesList/README.md) , [`help.timezonesListNotModified`](../../constructor/help.timezonesListNotModified/README.md) , [`inputBusinessAwayMessage`](../../constructor/inputBusinessAwayMessage/README.md) , [`inputBusinessGreetingMessage`](../../constructor/inputBusinessGreetingMessage/README.md) , [`inputBusinessRecipients`](../../constructor/inputBusinessRecipients/README.md) , [`inputQuickReplyShortcut`](../../constructor/inputQuickReplyShortcut/README.md) , [`inputQuickReplyShortcutId`](../../constructor/inputQuickReplyShortcutId/README.md) , [`messages.dialogFilters`](../../constructor/messages.dialogFilters/README.md) , [`messages.quickReplies`](../../constructor/messages.quickReplies/README.md) , [`messages.quickRepliesNotModified`](../../constructor/messages.quickRepliesNotModified/README.md) , [`quickReply`](../../constructor/quickReply/README.md) , [`timezone`](../../constructor/timezone/README.md) , [`updateDeleteQuickReply`](../../constructor/updateDeleteQuickReply/README.md) , [`updateDeleteQuickReplyMessages`](../../constructor/updateDeleteQuickReplyMessages/README.md) , [`updateNewQuickReply`](../../constructor/updateNewQuickReply/README.md) , [`updateQuickReplies`](../../constructor/updateQuickReplies/README.md) , [`updateQuickReplyMessage`](../../constructor/updateQuickReplyMessage/README.md)

### Changed 4

```diff
- dialogFilter#7438f7e8 flags:# contacts:flags.0?true non_contacts:flags.1?true groups:flags.2?true broadcasts:flags.3?true bots:flags.4?true exclude_muted:flags.11?true exclude_read:flags.12?true exclude_archived:flags.13?true id:int title:string emoticon:flags.25?string pinned_peers:Vector<InputPeer> include_peers:Vector<InputPeer> exclude_peers:Vector<InputPeer> = DialogFilter;
+ dialogFilter#5fb5523b flags:# contacts:flags.0?true non_contacts:flags.1?true groups:flags.2?true broadcasts:flags.3?true bots:flags.4?true exclude_muted:flags.11?true exclude_read:flags.12?true exclude_archived:flags.13?true id:int title:string emoticon:flags.25?string color:flags.27?int pinned_peers:Vector<InputPeer> include_peers:Vector<InputPeer> exclude_peers:Vector<InputPeer> = DialogFilter;
- dialogFilterChatlist#d64a04a8 flags:# has_my_invites:flags.26?true id:int title:string emoticon:flags.25?string pinned_peers:Vector<InputPeer> include_peers:Vector<InputPeer> = DialogFilter;
+ dialogFilterChatlist#9fe28ea4 flags:# has_my_invites:flags.26?true id:int title:string emoticon:flags.25?string color:flags.27?int pinned_peers:Vector<InputPeer> include_peers:Vector<InputPeer> = DialogFilter;
- message#1e4c8a69 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true from_scheduled:flags.18?true legacy:flags.19?true edit_hide:flags.21?true pinned:flags.24?true noforwards:flags.26?true invert_media:flags.27?true id:int from_id:flags.8?Peer from_boosts_applied:flags.29?int peer_id:Peer saved_peer_id:flags.28?Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?long reply_to:flags.3?MessageReplyHeader date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int forwards:flags.10?int replies:flags.23?MessageReplies edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long reactions:flags.20?MessageReactions restriction_reason:flags.22?Vector<RestrictionReason> ttl_period:flags.25?int = Message;
+ message#a66c7efc flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true from_scheduled:flags.18?true legacy:flags.19?true edit_hide:flags.21?true pinned:flags.24?true noforwards:flags.26?true invert_media:flags.27?true id:int from_id:flags.8?Peer from_boosts_applied:flags.29?int peer_id:Peer saved_peer_id:flags.28?Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?long reply_to:flags.3?MessageReplyHeader date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int forwards:flags.10?int replies:flags.23?MessageReplies edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long reactions:flags.20?MessageReactions restriction_reason:flags.22?Vector<RestrictionReason> ttl_period:flags.25?int quick_reply_shortcut_id:flags.30?int = Message;
- userFull#b9b12c6c flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true translations_disabled:flags.23?true stories_pinned_available:flags.26?true blocked_my_stories_from:flags.27?true wallpaper_overridden:flags.28?true contact_require_premium:flags.29?true read_dates_private:flags.30?true id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights premium_gifts:flags.19?Vector<PremiumGiftOption> wallpaper:flags.24?WallPaper stories:flags.25?PeerStories = UserFull;
+ userFull#22ff3e85 flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true translations_disabled:flags.23?true stories_pinned_available:flags.26?true blocked_my_stories_from:flags.27?true wallpaper_overridden:flags.28?true contact_require_premium:flags.29?true read_dates_private:flags.30?true flags2:# id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights premium_gifts:flags.19?Vector<PremiumGiftOption> wallpaper:flags.24?WallPaper stories:flags.25?PeerStories business_work_hours:flags2.0?BusinessWorkHours business_location:flags2.1?BusinessLocation business_greeting_message:flags2.2?BusinessGreetingMessage business_away_message:flags2.3?BusinessAwayMessage = UserFull;
```

[`dialogFilter`](../../constructor/dialogFilter/README.md) , [`dialogFilterChatlist`](../../constructor/dialogFilterChatlist/README.md) , [`message`](../../constructor/message/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Types `+18`

### Added 18

[`account.ConnectedBots`](../../type/account.ConnectedBots/README.md) , [`BusinessAwayMessage`](../../type/BusinessAwayMessage/README.md) , [`BusinessAwayMessageSchedule`](../../type/BusinessAwayMessageSchedule/README.md) , [`BusinessGreetingMessage`](../../type/BusinessGreetingMessage/README.md) , [`BusinessLocation`](../../type/BusinessLocation/README.md) , [`BusinessRecipients`](../../type/BusinessRecipients/README.md) , [`BusinessWeeklyOpen`](../../type/BusinessWeeklyOpen/README.md) , [`BusinessWorkHours`](../../type/BusinessWorkHours/README.md) , [`ConnectedBot`](../../type/ConnectedBot/README.md) , [`help.TimezonesList`](../../type/help.TimezonesList/README.md) , [`InputBusinessAwayMessage`](../../type/InputBusinessAwayMessage/README.md) , [`InputBusinessGreetingMessage`](../../type/InputBusinessGreetingMessage/README.md) , [`InputBusinessRecipients`](../../type/InputBusinessRecipients/README.md) , [`InputQuickReplyShortcut`](../../type/InputQuickReplyShortcut/README.md) , [`messages.DialogFilters`](../../type/messages.DialogFilters/README.md) , [`messages.QuickReplies`](../../type/messages.QuickReplies/README.md) , [`QuickReply`](../../type/QuickReply/README.md) , [`Timezone`](../../type/Timezone/README.md)
