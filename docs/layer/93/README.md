[Overview](../../README.md) / [Layers](../../layers.md) / Layer 93

# Layer 93

Compared with layer 92

* Date : 2019-01-17
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/d2d6b319b649e7e07e172cea18a814e3a17395f3/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 92](../../layer/92/README.md)
* Next : [Layer 94](../../layer/94/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/93/](https://tl.liveproto.dev/layer/93/)

## Methods `+6 ~4 -4`

### Added 6

```diff
+ account.getWallPaper#fc8ddbea wallpaper:InputWallPaper = WallPaper;
+ account.installWallPaper#4a0378ce wallpaper:InputWallPaper = Bool;
+ account.saveWallPaper#189581b3 wallpaper:InputWallPaper unsave:Bool = Bool;
+ account.uploadWallPaper#c7ba9b4d file:InputFile mime_type:string = WallPaper;
+ messages.editChatAbout#def60797 peer:InputPeer about:string = Bool;
+ messages.editChatDefaultBannedRights#a5866b41 peer:InputPeer banned_rights:ChatBannedRights = Updates;
```

[`account.getWallPaper`](../../method/account.getWallPaper/README.md) , [`account.installWallPaper`](../../method/account.installWallPaper/README.md) , [`account.saveWallPaper`](../../method/account.saveWallPaper/README.md) , [`account.uploadWallPaper`](../../method/account.uploadWallPaper/README.md) , [`messages.editChatAbout`](../../method/messages.editChatAbout/README.md) , [`messages.editChatDefaultBannedRights`](../../method/messages.editChatDefaultBannedRights/README.md)

### Changed 4

```diff
- account.getWallPapers#c04cfac2 = Vector<WallPaper>;
+ account.getWallPapers#aabb1763 hash:int = account.WallPapers;
- channels.editAdmin#20b88214 channel:InputChannel user_id:InputUser admin_rights:ChannelAdminRights = Updates;
+ channels.editAdmin#70f893ba channel:InputChannel user_id:InputUser admin_rights:ChatAdminRights = Updates;
- channels.editBanned#bfd915cd channel:InputChannel user_id:InputUser banned_rights:ChannelBannedRights = Updates;
+ channels.editBanned#72796912 channel:InputChannel user_id:InputUser banned_rights:ChatBannedRights = Updates;
- messages.exportChatInvite#7d885289 chat_id:int = ExportedChatInvite;
+ messages.exportChatInvite#df7534c peer:InputPeer = ExportedChatInvite;
```

[`account.getWallPapers`](../../method/account.getWallPapers/README.md) , [`channels.editAdmin`](../../method/channels.editAdmin/README.md) , [`channels.editBanned`](../../method/channels.editBanned/README.md) , [`messages.exportChatInvite`](../../method/messages.exportChatInvite/README.md)

### Removed 4

```diff
- channels.editAbout#13e27f1e channel:InputChannel about:string = Bool;
- channels.exportInvite#c7560885 channel:InputChannel = ExportedChatInvite;
- channels.toggleInvites#49609307 channel:InputChannel enabled:Bool = Updates;
- messages.toggleChatAdmins#ec8bd9e1 chat_id:int enabled:Bool = Updates;
```

## Constructors `+10 ~7 -4`

### Added 10

```diff
+ account.wallPapers#702b65a9 hash:int wallpapers:Vector<WallPaper> = account.WallPapers;
+ account.wallPapersNotModified#1c199183 = account.WallPapers;
+ channelAdminLogEventActionDefaultBannedRights#2df5fc0a prev_banned_rights:ChatBannedRights new_banned_rights:ChatBannedRights = ChannelAdminLogEventAction;
+ channelAdminLogEventActionStopPoll#8f079643 message:Message = ChannelAdminLogEventAction;
+ channelParticipantsContacts#bb6ae88d q:string = ChannelParticipantsFilter;
+ chatAdminRights#5fb224d5 flags:# change_info:flags.0?true post_messages:flags.1?true edit_messages:flags.2?true delete_messages:flags.3?true ban_users:flags.4?true invite_users:flags.5?true pin_messages:flags.7?true add_admins:flags.9?true = ChatAdminRights;
+ chatBannedRights#9f120418 flags:# view_messages:flags.0?true send_messages:flags.1?true send_media:flags.2?true send_stickers:flags.3?true send_gifs:flags.4?true send_games:flags.5?true send_inline:flags.6?true embed_links:flags.7?true send_polls:flags.8?true change_info:flags.10?true invite_users:flags.15?true pin_messages:flags.17?true until_date:int = ChatBannedRights;
+ inputWallPaper#e630b979 id:long access_hash:long = InputWallPaper;
+ inputWallPaperSlug#72091c80 slug:string = InputWallPaper;
+ updateChatDefaultBannedRights#54c01850 peer:Peer default_banned_rights:ChatBannedRights version:int = Update;
```

[`account.wallPapers`](../../constructor/account.wallPapers/README.md) , [`account.wallPapersNotModified`](../../constructor/account.wallPapersNotModified/README.md) , [`channelAdminLogEventActionDefaultBannedRights`](../../constructor/channelAdminLogEventActionDefaultBannedRights/README.md) , [`channelAdminLogEventActionStopPoll`](../../constructor/channelAdminLogEventActionStopPoll/README.md) , [`channelParticipantsContacts`](../../constructor/channelParticipantsContacts/README.md) , [`chatAdminRights`](../../constructor/chatAdminRights/README.md) , [`chatBannedRights`](../../constructor/chatBannedRights/README.md) , [`inputWallPaper`](../../constructor/inputWallPaper/README.md) , [`inputWallPaperSlug`](../../constructor/inputWallPaperSlug/README.md) , [`updateChatDefaultBannedRights`](../../constructor/updateChatDefaultBannedRights/README.md)

### Changed 7

```diff
- channel#c88974ac flags:# creator:flags.0?true left:flags.2?true editor:flags.3?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true democracy:flags.10?true signatures:flags.11?true min:flags.12?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string admin_rights:flags.14?ChannelAdminRights banned_rights:flags.15?ChannelBannedRights participants_count:flags.17?int = Chat;
+ channel#4df30834 flags:# creator:flags.0?true left:flags.2?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true signatures:flags.11?true min:flags.12?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string admin_rights:flags.14?ChatAdminRights banned_rights:flags.15?ChatBannedRights default_banned_rights:flags.18?ChatBannedRights participants_count:flags.17?int = Chat;
- channelParticipantAdmin#a82fa898 flags:# can_edit:flags.0?true user_id:int inviter_id:int promoted_by:int date:int admin_rights:ChannelAdminRights = ChannelParticipant;
+ channelParticipantAdmin#5daa6e23 flags:# can_edit:flags.0?true self:flags.1?true user_id:int inviter_id:flags.1?int promoted_by:int date:int admin_rights:ChatAdminRights = ChannelParticipant;
- channelParticipantBanned#222c1886 flags:# left:flags.0?true user_id:int kicked_by:int date:int banned_rights:ChannelBannedRights = ChannelParticipant;
+ channelParticipantBanned#1c0facaf flags:# left:flags.0?true user_id:int kicked_by:int date:int banned_rights:ChatBannedRights = ChannelParticipant;
- chat#d91cdd54 flags:# creator:flags.0?true kicked:flags.1?true left:flags.2?true admins_enabled:flags.3?true admin:flags.4?true deactivated:flags.5?true id:int title:string photo:ChatPhoto participants_count:int date:int version:int migrated_to:flags.6?InputChannel = Chat;
+ chat#3bda1bde flags:# creator:flags.0?true kicked:flags.1?true left:flags.2?true deactivated:flags.5?true id:int title:string photo:ChatPhoto participants_count:int date:int version:int migrated_to:flags.6?InputChannel admin_rights:flags.14?ChatAdminRights default_banned_rights:flags.18?ChatBannedRights = Chat;
- chatFull#edd2a791 flags:# id:int participants:ChatParticipants chat_photo:flags.2?Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:flags.3?Vector<BotInfo> pinned_msg_id:flags.6?int = ChatFull;
+ chatFull#22a235da flags:# can_set_username:flags.7?true id:int about:string participants:ChatParticipants chat_photo:flags.2?Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:flags.3?Vector<BotInfo> pinned_msg_id:flags.6?int = ChatFull;
- document#59534e4c id:long access_hash:long file_reference:bytes date:int mime_type:string size:int thumb:PhotoSize dc_id:int attributes:Vector<DocumentAttribute> = Document;
+ document#9ba29cc1 flags:# id:long access_hash:long file_reference:bytes date:int mime_type:string size:int thumbs:flags.0?Vector<PhotoSize> dc_id:int attributes:Vector<DocumentAttribute> = Document;
- wallPaper#ccb03657 id:int title:string sizes:Vector<PhotoSize> color:int = WallPaper;
+ wallPaper#f04f91ec id:long flags:# creator:flags.0?true default:flags.1?true access_hash:long slug:string document:Document = WallPaper;
```

[`channel`](../../constructor/channel/README.md) , [`channelParticipantAdmin`](../../constructor/channelParticipantAdmin/README.md) , [`channelParticipantBanned`](../../constructor/channelParticipantBanned/README.md) , [`chat`](../../constructor/chat/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`document`](../../constructor/document/README.md) , [`wallPaper`](../../constructor/wallPaper/README.md)

### Removed 4

```diff
- channelAdminRights#5d7ceba5 flags:# change_info:flags.0?true post_messages:flags.1?true edit_messages:flags.2?true delete_messages:flags.3?true ban_users:flags.4?true invite_users:flags.5?true invite_link:flags.6?true pin_messages:flags.7?true add_admins:flags.9?true manage_call:flags.10?true = ChannelAdminRights;
- channelBannedRights#58cf4249 flags:# view_messages:flags.0?true send_messages:flags.1?true send_media:flags.2?true send_stickers:flags.3?true send_gifs:flags.4?true send_games:flags.5?true send_inline:flags.6?true embed_links:flags.7?true until_date:int = ChannelBannedRights;
- updateChatAdmins#6e947941 chat_id:int enabled:Bool version:int = Update;
- wallPaperSolid#63117f24 id:int title:string bg_color:int color:int = WallPaper;
```

## Types `+4 -2`

### Added 4

[`account.WallPapers`](../../type/account.WallPapers/README.md) , [`ChatAdminRights`](../../type/ChatAdminRights/README.md) , [`ChatBannedRights`](../../type/ChatBannedRights/README.md) , [`InputWallPaper`](../../type/InputWallPaper/README.md)

### Removed 2

`ChannelAdminRights` , `ChannelBannedRights`
