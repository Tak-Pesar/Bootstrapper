[Overview](../../README.md) / [Layers](../../layers.md) / Layer 68

# Layer 68

Compared with layer 67

* Date : 2017-06-29
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/330b4a0b0098ab2b5b18330008a4b42a693e1d82/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 67](../../layer/67/README.md)
* Next : [Layer 69](../../layer/69/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/68/](https://tl.liveproto.dev/layer/68/)

## Methods `+5 ~4 -1`

### Added 5

```diff
+ channels.editBanned#bfd915cd channel:InputChannel user_id:InputUser banned_rights:ChannelBannedRights = Updates;
+ channels.getAdminLog#33ddf480 flags:# channel:InputChannel q:string events_filter:flags.0?ChannelAdminLogEventsFilter admins:flags.1?Vector<InputUser> max_id:long min_id:long limit:int = channels.AdminLogResults;
+ stickers.addStickerToSet#8653febe stickerset:InputStickerSet sticker:InputStickerSetItem = messages.StickerSet;
+ stickers.changeStickerPosition#4ed705ca sticker:InputDocument position:int = Bool;
+ stickers.removeStickerFromSet#4255934 sticker:InputDocument = Bool;
```

[`channels.editBanned`](../../method/channels.editBanned/README.md) , [`channels.getAdminLog`](../../method/channels.getAdminLog/README.md) , [`stickers.addStickerToSet`](../../method/stickers.addStickerToSet/README.md) , [`stickers.changeStickerPosition`](../../method/stickers.changeStickerPosition/README.md) , [`stickers.removeStickerFromSet`](../../method/stickers.removeStickerFromSet/README.md)

### Changed 4

```diff
- channels.editAdmin#eb7611d0 channel:InputChannel user_id:InputUser role:ChannelParticipantRole = Updates;
+ channels.editAdmin#20b88214 channel:InputChannel user_id:InputUser admin_rights:ChannelAdminRights = Updates;
- contacts.getTopPeers#d4982db5 flags:# correspondents:flags.0?true bots_pm:flags.1?true bots_inline:flags.2?true groups:flags.10?true channels:flags.15?true offset:int limit:int hash:int = contacts.TopPeers;
+ contacts.getTopPeers#d4982db5 flags:# correspondents:flags.0?true bots_pm:flags.1?true bots_inline:flags.2?true phone_calls:flags.3?true groups:flags.10?true channels:flags.15?true offset:int limit:int hash:int = contacts.TopPeers;
- messages.search#d4569248 flags:# peer:InputPeer q:string filter:MessagesFilter min_date:int max_date:int offset:int max_id:int limit:int = messages.Messages;
+ messages.search#f288a275 flags:# peer:InputPeer q:string from_id:flags.0?InputUser filter:MessagesFilter min_date:int max_date:int offset:int max_id:int limit:int = messages.Messages;
- stickers.createStickerSet#4da2730c flags:# masks:flags.0?true user_id:InputUser title:string short_name:string stickers:Vector<InputStickerSetItem> = Bool;
+ stickers.createStickerSet#9bd86e6a flags:# masks:flags.0?true user_id:InputUser title:string short_name:string stickers:Vector<InputStickerSetItem> = messages.StickerSet;
```

[`channels.editAdmin`](../../method/channels.editAdmin/README.md) , [`contacts.getTopPeers`](../../method/contacts.getTopPeers/README.md) , [`messages.search`](../../method/messages.search/README.md) , [`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md)

### Removed 1

```diff
- channels.kickFromChannel#a672de14 channel:InputChannel user_id:InputUser kicked:Bool = Updates;
```

## Constructors `+25 ~7 -6`

### Added 25

```diff
+ channelAdminLogEvent#3b5a3e40 id:long date:int user_id:int action:ChannelAdminLogEventAction = ChannelAdminLogEvent;
+ channelAdminLogEventActionChangeAbout#55188a2e prev_value:string new_value:string = ChannelAdminLogEventAction;
+ channelAdminLogEventActionChangePhoto#b82f55c3 prev_photo:ChatPhoto new_photo:ChatPhoto = ChannelAdminLogEventAction;
+ channelAdminLogEventActionChangeTitle#e6dfb825 prev_value:string new_value:string = ChannelAdminLogEventAction;
+ channelAdminLogEventActionChangeUsername#6a4afc38 prev_value:string new_value:string = ChannelAdminLogEventAction;
+ channelAdminLogEventActionDeleteMessage#42e047bb message:Message = ChannelAdminLogEventAction;
+ channelAdminLogEventActionEditMessage#709b2405 prev_message:Message new_message:Message = ChannelAdminLogEventAction;
+ channelAdminLogEventActionParticipantInvite#e31c34d8 participant:ChannelParticipant = ChannelAdminLogEventAction;
+ channelAdminLogEventActionParticipantJoin#183040d3 = ChannelAdminLogEventAction;
+ channelAdminLogEventActionParticipantLeave#f89777f2 = ChannelAdminLogEventAction;
+ channelAdminLogEventActionParticipantToggleAdmin#d5676710 prev_participant:ChannelParticipant new_participant:ChannelParticipant = ChannelAdminLogEventAction;
+ channelAdminLogEventActionParticipantToggleBan#e6d83d7e prev_participant:ChannelParticipant new_participant:ChannelParticipant = ChannelAdminLogEventAction;
+ channelAdminLogEventActionToggleInvites#1b7907ae new_value:Bool = ChannelAdminLogEventAction;
+ channelAdminLogEventActionToggleSignatures#26ae0971 new_value:Bool = ChannelAdminLogEventAction;
+ channelAdminLogEventActionUpdatePinned#e9e82c18 message:Message = ChannelAdminLogEventAction;
+ channelAdminLogEventsFilter#ea107ae4 flags:# join:flags.0?true leave:flags.1?true invite:flags.2?true ban:flags.3?true unban:flags.4?true kick:flags.5?true unkick:flags.6?true promote:flags.7?true demote:flags.8?true info:flags.9?true settings:flags.10?true pinned:flags.11?true edit:flags.12?true delete:flags.13?true = ChannelAdminLogEventsFilter;
+ channelAdminRights#5d7ceba5 flags:# change_info:flags.0?true post_messages:flags.1?true edit_messages:flags.2?true delete_messages:flags.3?true ban_users:flags.4?true invite_users:flags.5?true invite_link:flags.6?true pin_messages:flags.7?true add_admins:flags.9?true = ChannelAdminRights;
+ channelBannedRights#58cf4249 flags:# view_messages:flags.0?true send_messages:flags.1?true send_media:flags.2?true send_stickers:flags.3?true send_gifs:flags.4?true send_games:flags.5?true send_inline:flags.6?true embed_links:flags.7?true until_date:int = ChannelBannedRights;
+ channelParticipantAdmin#a82fa898 flags:# can_edit:flags.0?true user_id:int inviter_id:int promoted_by:int date:int admin_rights:ChannelAdminRights = ChannelParticipant;
+ channelParticipantBanned#222c1886 flags:# left:flags.0?true user_id:int kicked_by:int date:int banned_rights:ChannelBannedRights = ChannelParticipant;
+ channelParticipantsBanned#1427a5e1 q:string = ChannelParticipantsFilter;
+ channelParticipantsSearch#656ac4b q:string = ChannelParticipantsFilter;
+ channels.adminLogResults#ed8af74d events:Vector<ChannelAdminLogEvent> chats:Vector<Chat> users:Vector<User> = channels.AdminLogResults;
+ pageBlockAudio#31b81a7f audio_id:long caption:RichText = PageBlock;
+ topPeerCategoryPhoneCalls#1e76a78c = TopPeerCategory;
```

[`channelAdminLogEvent`](../../constructor/channelAdminLogEvent/README.md) , [`channelAdminLogEventActionChangeAbout`](../../constructor/channelAdminLogEventActionChangeAbout/README.md) , [`channelAdminLogEventActionChangePhoto`](../../constructor/channelAdminLogEventActionChangePhoto/README.md) , [`channelAdminLogEventActionChangeTitle`](../../constructor/channelAdminLogEventActionChangeTitle/README.md) , [`channelAdminLogEventActionChangeUsername`](../../constructor/channelAdminLogEventActionChangeUsername/README.md) , [`channelAdminLogEventActionDeleteMessage`](../../constructor/channelAdminLogEventActionDeleteMessage/README.md) , [`channelAdminLogEventActionEditMessage`](../../constructor/channelAdminLogEventActionEditMessage/README.md) , [`channelAdminLogEventActionParticipantInvite`](../../constructor/channelAdminLogEventActionParticipantInvite/README.md) , [`channelAdminLogEventActionParticipantJoin`](../../constructor/channelAdminLogEventActionParticipantJoin/README.md) , [`channelAdminLogEventActionParticipantLeave`](../../constructor/channelAdminLogEventActionParticipantLeave/README.md) , [`channelAdminLogEventActionParticipantToggleAdmin`](../../constructor/channelAdminLogEventActionParticipantToggleAdmin/README.md) , [`channelAdminLogEventActionParticipantToggleBan`](../../constructor/channelAdminLogEventActionParticipantToggleBan/README.md) , [`channelAdminLogEventActionToggleInvites`](../../constructor/channelAdminLogEventActionToggleInvites/README.md) , [`channelAdminLogEventActionToggleSignatures`](../../constructor/channelAdminLogEventActionToggleSignatures/README.md) , [`channelAdminLogEventActionUpdatePinned`](../../constructor/channelAdminLogEventActionUpdatePinned/README.md) , [`channelAdminLogEventsFilter`](../../constructor/channelAdminLogEventsFilter/README.md) , [`channelParticipantAdmin`](../../constructor/channelParticipantAdmin/README.md) , [`channelParticipantBanned`](../../constructor/channelParticipantBanned/README.md) , [`channelParticipantsBanned`](../../constructor/channelParticipantsBanned/README.md) , [`channelParticipantsSearch`](../../constructor/channelParticipantsSearch/README.md) , [`channels.adminLogResults`](../../constructor/channels.adminLogResults/README.md) , [`pageBlockAudio`](../../constructor/pageBlockAudio/README.md) , [`topPeerCategoryPhoneCalls`](../../constructor/topPeerCategoryPhoneCalls/README.md)

### Changed 7

```diff
- channel#a14dca52 flags:# creator:flags.0?true kicked:flags.1?true left:flags.2?true editor:flags.3?true moderator:flags.4?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true democracy:flags.10?true signatures:flags.11?true min:flags.12?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string = Chat;
+ channel#cb44b1c flags:# creator:flags.0?true left:flags.2?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true democracy:flags.10?true signatures:flags.11?true min:flags.12?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string admin_rights:flags.14?ChannelAdminRights banned_rights:flags.15?ChannelBannedRights = Chat;
- channelForbidden#8537784f flags:# broadcast:flags.5?true megagroup:flags.8?true id:int access_hash:long title:string = Chat;
+ channelForbidden#289da732 flags:# broadcast:flags.5?true megagroup:flags.8?true id:int access_hash:long title:string until_date:flags.16?int = Chat;
- channelFull#c3d5512f flags:# can_view_participants:flags.3?true can_set_username:flags.6?true id:int about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?int migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int = ChatFull;
+ channelFull#95cb5f57 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true id:int about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?int migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int = ChatFull;
- channelParticipantsKicked#3c37bb7a = ChannelParticipantsFilter;
+ channelParticipantsKicked#a3b54985 q:string = ChannelParticipantsFilter;
- dcOption#5d8c6cc flags:# ipv6:flags.0?true media_only:flags.1?true tcpo_only:flags.2?true cdn:flags.3?true id:int ip_address:string port:int = DcOption;
+ dcOption#5d8c6cc flags:# ipv6:flags.0?true media_only:flags.1?true tcpo_only:flags.2?true cdn:flags.3?true static:flags.4?true id:int ip_address:string port:int = DcOption;
- pageFull#d7a19d69 blocks:Vector<PageBlock> photos:Vector<Photo> videos:Vector<Document> = Page;
+ pageFull#556ec7aa blocks:Vector<PageBlock> photos:Vector<Photo> documents:Vector<Document> = Page;
- pagePart#8dee6c44 blocks:Vector<PageBlock> photos:Vector<Photo> videos:Vector<Document> = Page;
+ pagePart#8e3f9ebe blocks:Vector<PageBlock> photos:Vector<Photo> documents:Vector<Document> = Page;
```

[`channel`](../../constructor/channel/README.md) , [`channelForbidden`](../../constructor/channelForbidden/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`channelParticipantsKicked`](../../constructor/channelParticipantsKicked/README.md) , [`dcOption`](../../constructor/dcOption/README.md)

### Removed 6

```diff
- channelParticipantEditor#98192d61 user_id:int inviter_id:int date:int = ChannelParticipant;
- channelParticipantKicked#8cc5e69a user_id:int kicked_by:int date:int = ChannelParticipant;
- channelParticipantModerator#91057fef user_id:int inviter_id:int date:int = ChannelParticipant;
- channelRoleEditor#820bfe8c = ChannelParticipantRole;
- channelRoleEmpty#b285a0c6 = ChannelParticipantRole;
- channelRoleModerator#9618d975 = ChannelParticipantRole;
```

## Types `+6 -1`

### Added 6

`ChannelAdminRights` , `ChannelBannedRights`

[`ChannelAdminLogEvent`](../../type/ChannelAdminLogEvent/README.md) , [`ChannelAdminLogEventAction`](../../type/ChannelAdminLogEventAction/README.md) , [`ChannelAdminLogEventsFilter`](../../type/ChannelAdminLogEventsFilter/README.md) , [`channels.AdminLogResults`](../../type/channels.AdminLogResults/README.md)

### Removed 1

`ChannelParticipantRole`
