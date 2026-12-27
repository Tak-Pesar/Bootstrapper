[Overview](../../README.md) / [Layers](../../layers.md) / Layer 122

# Layer 122

Compared with layer 121

* Date : 2020-12-22
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/d16bc36bae712091529645eb8efbeb60f05a4263/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 121](../../layer/121/README.md)
* Next : [Layer 123](../../layer/123/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/122/](https://tl.liveproto.dev/layer/122/)

## Methods `+10`

### Added 10

```diff
+ phone.checkGroupCall#b74a7bea call:InputGroupCall source:int = Bool;
+ phone.createGroupCall#bd3dabe0 peer:InputPeer random_id:int = Updates;
+ phone.discardGroupCall#7a777135 call:InputGroupCall = Updates;
+ phone.editGroupCallMember#63146ae4 flags:# muted:flags.0?true call:InputGroupCall user_id:InputUser = Updates;
+ phone.getGroupCall#c7cb017 call:InputGroupCall = phone.GroupCall;
+ phone.getGroupParticipants#c9f1d285 call:InputGroupCall ids:Vector<int> sources:Vector<int> offset:string limit:int = phone.GroupParticipants;
+ phone.inviteToGroupCall#7b393160 call:InputGroupCall users:Vector<InputUser> = Updates;
+ phone.joinGroupCall#5f9c8e62 flags:# muted:flags.0?true call:InputGroupCall params:DataJSON = Updates;
+ phone.leaveGroupCall#500377f9 call:InputGroupCall source:int = Updates;
+ phone.toggleGroupCallSettings#74bbb43d flags:# call:InputGroupCall join_muted:flags.0?Bool = Updates;
```

[`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.getGroupParticipants`](../../method/phone.getGroupParticipants/README.md) , [`phone.inviteToGroupCall`](../../method/phone.inviteToGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md) , [`phone.leaveGroupCall`](../../method/phone.leaveGroupCall/README.md) , [`phone.toggleGroupCallSettings`](../../method/phone.toggleGroupCallSettings/README.md)

## Constructors `+22 ~9`

### Added 22

```diff
+ channelAdminLogEventActionDiscardGroupCall#db9f9140 call:InputGroupCall = ChannelAdminLogEventAction;
+ channelAdminLogEventActionParticipantMute#f92424d2 participant:GroupCallParticipant = ChannelAdminLogEventAction;
+ channelAdminLogEventActionParticipantUnmute#e64429c0 participant:GroupCallParticipant = ChannelAdminLogEventAction;
+ channelAdminLogEventActionStartGroupCall#23209745 call:InputGroupCall = ChannelAdminLogEventAction;
+ channelAdminLogEventActionToggleGroupCallSetting#56d6a247 join_muted:Bool = ChannelAdminLogEventAction;
+ groupCall#55903081 flags:# join_muted:flags.1?true can_change_join_muted:flags.2?true id:long access_hash:long participants_count:int params:flags.0?DataJSON version:int = GroupCall;
+ groupCallDiscarded#7780bcb4 id:long access_hash:long duration:int = GroupCall;
+ groupCallParticipant#56b087c9 flags:# muted:flags.0?true left:flags.1?true can_self_unmute:flags.2?true just_joined:flags.4?true versioned:flags.5?true user_id:int date:int active_date:flags.3?int source:int = GroupCallParticipant;
+ inlineQueryPeerTypeBroadcast#6334ee9a = InlineQueryPeerType;
+ inlineQueryPeerTypeChat#d766c50a = InlineQueryPeerType;
+ inlineQueryPeerTypeMegagroup#5ec4be43 = InlineQueryPeerType;
+ inlineQueryPeerTypePM#833c0fac = InlineQueryPeerType;
+ inlineQueryPeerTypeSameBotPM#3081ed9d = InlineQueryPeerType;
+ inputGroupCall#d8aa840f id:long access_hash:long = InputGroupCall;
+ messageActionGroupCall#7a0d7f42 flags:# call:InputGroupCall duration:flags.0?int = MessageAction;
+ messageActionInviteToGroupCall#76b9f11a call:InputGroupCall users:Vector<int> = MessageAction;
+ phone.groupCall#66ab0bfc call:GroupCall participants:Vector<GroupCallParticipant> participants_next_offset:string users:Vector<User> = phone.GroupCall;
+ phone.groupParticipants#9cfeb92d count:int participants:Vector<GroupCallParticipant> next_offset:string users:Vector<User> version:int = phone.GroupParticipants;
+ speakingInGroupCallAction#d92c2285 = SendMessageAction;
+ updateChat#1330a196 chat_id:int = Update;
+ updateGroupCall#a45eb99b chat_id:int call:GroupCall = Update;
+ updateGroupCallParticipants#f2ebdb4e call:InputGroupCall participants:Vector<GroupCallParticipant> version:int = Update;
```

[`channelAdminLogEventActionDiscardGroupCall`](../../constructor/channelAdminLogEventActionDiscardGroupCall/README.md) , [`channelAdminLogEventActionParticipantMute`](../../constructor/channelAdminLogEventActionParticipantMute/README.md) , [`channelAdminLogEventActionParticipantUnmute`](../../constructor/channelAdminLogEventActionParticipantUnmute/README.md) , [`channelAdminLogEventActionStartGroupCall`](../../constructor/channelAdminLogEventActionStartGroupCall/README.md) , [`channelAdminLogEventActionToggleGroupCallSetting`](../../constructor/channelAdminLogEventActionToggleGroupCallSetting/README.md) , [`groupCall`](../../constructor/groupCall/README.md) , [`groupCallDiscarded`](../../constructor/groupCallDiscarded/README.md) , [`groupCallParticipant`](../../constructor/groupCallParticipant/README.md) , [`inlineQueryPeerTypeBroadcast`](../../constructor/inlineQueryPeerTypeBroadcast/README.md) , [`inlineQueryPeerTypeChat`](../../constructor/inlineQueryPeerTypeChat/README.md) , [`inlineQueryPeerTypeMegagroup`](../../constructor/inlineQueryPeerTypeMegagroup/README.md) , [`inlineQueryPeerTypePM`](../../constructor/inlineQueryPeerTypePM/README.md) , [`inlineQueryPeerTypeSameBotPM`](../../constructor/inlineQueryPeerTypeSameBotPM/README.md) , [`inputGroupCall`](../../constructor/inputGroupCall/README.md) , [`messageActionGroupCall`](../../constructor/messageActionGroupCall/README.md) , [`messageActionInviteToGroupCall`](../../constructor/messageActionInviteToGroupCall/README.md) , [`phone.groupCall`](../../constructor/phone.groupCall/README.md) , [`phone.groupParticipants`](../../constructor/phone.groupParticipants/README.md) , [`speakingInGroupCallAction`](../../constructor/speakingInGroupCallAction/README.md) , [`updateChat`](../../constructor/updateChat/README.md) , [`updateGroupCall`](../../constructor/updateGroupCall/README.md) , [`updateGroupCallParticipants`](../../constructor/updateGroupCallParticipants/README.md)

### Changed 9

```diff
- channel#d31a961e flags:# creator:flags.0?true left:flags.2?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true signatures:flags.11?true min:flags.12?true scam:flags.19?true has_link:flags.20?true has_geo:flags.21?true slowmode_enabled:flags.22?true call_active:flags.23?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?Vector<RestrictionReason> admin_rights:flags.14?ChatAdminRights banned_rights:flags.15?ChatBannedRights default_banned_rights:flags.18?ChatBannedRights participants_count:flags.17?int = Chat;
+ channel#d31a961e flags:# creator:flags.0?true left:flags.2?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true signatures:flags.11?true min:flags.12?true scam:flags.19?true has_link:flags.20?true has_geo:flags.21?true slowmode_enabled:flags.22?true call_active:flags.23?true call_not_empty:flags.24?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?Vector<RestrictionReason> admin_rights:flags.14?ChatAdminRights banned_rights:flags.15?ChatBannedRights default_banned_rights:flags.18?ChatBannedRights participants_count:flags.17?int = Chat;
- channelAdminLogEventsFilter#ea107ae4 flags:# join:flags.0?true leave:flags.1?true invite:flags.2?true ban:flags.3?true unban:flags.4?true kick:flags.5?true unkick:flags.6?true promote:flags.7?true demote:flags.8?true info:flags.9?true settings:flags.10?true pinned:flags.11?true edit:flags.12?true delete:flags.13?true = ChannelAdminLogEventsFilter;
+ channelAdminLogEventsFilter#ea107ae4 flags:# join:flags.0?true leave:flags.1?true invite:flags.2?true ban:flags.3?true unban:flags.4?true kick:flags.5?true unkick:flags.6?true promote:flags.7?true demote:flags.8?true info:flags.9?true settings:flags.10?true pinned:flags.11?true edit:flags.12?true delete:flags.13?true group_call:flags.14?true = ChannelAdminLogEventsFilter;
- channelFull#f0e6672a flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true id:int about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?int migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?int location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int = ChatFull;
+ channelFull#ef3a6acd flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true id:int about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?int migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?int location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall = ChatFull;
- chat#3bda1bde flags:# creator:flags.0?true kicked:flags.1?true left:flags.2?true deactivated:flags.5?true id:int title:string photo:ChatPhoto participants_count:int date:int version:int migrated_to:flags.6?InputChannel admin_rights:flags.14?ChatAdminRights default_banned_rights:flags.18?ChatBannedRights = Chat;
+ chat#3bda1bde flags:# creator:flags.0?true kicked:flags.1?true left:flags.2?true deactivated:flags.5?true call_active:flags.23?true call_not_empty:flags.24?true id:int title:string photo:ChatPhoto participants_count:int date:int version:int migrated_to:flags.6?InputChannel admin_rights:flags.14?ChatAdminRights default_banned_rights:flags.18?ChatBannedRights = Chat;
- chatAdminRights#5fb224d5 flags:# change_info:flags.0?true post_messages:flags.1?true edit_messages:flags.2?true delete_messages:flags.3?true ban_users:flags.4?true invite_users:flags.5?true pin_messages:flags.7?true add_admins:flags.9?true anonymous:flags.10?true = ChatAdminRights;
+ chatAdminRights#5fb224d5 flags:# change_info:flags.0?true post_messages:flags.1?true edit_messages:flags.2?true delete_messages:flags.3?true ban_users:flags.4?true invite_users:flags.5?true pin_messages:flags.7?true add_admins:flags.9?true anonymous:flags.10?true manage_call:flags.11?true = ChatAdminRights;
- chatFull#1b7c9db3 flags:# can_set_username:flags.7?true has_scheduled:flags.8?true id:int about:string participants:ChatParticipants chat_photo:flags.2?Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:flags.3?Vector<BotInfo> pinned_msg_id:flags.6?int folder_id:flags.11?int = ChatFull;
+ chatFull#dc8c181 flags:# can_set_username:flags.7?true has_scheduled:flags.8?true id:int about:string participants:ChatParticipants chat_photo:flags.2?Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:flags.3?Vector<BotInfo> pinned_msg_id:flags.6?int folder_id:flags.11?int call:flags.12?InputGroupCall = ChatFull;
- inputMediaDocument#23ab23d2 flags:# id:InputDocument ttl_seconds:flags.0?int = InputMedia;
+ inputMediaDocument#33473058 flags:# id:InputDocument ttl_seconds:flags.0?int query:flags.1?string = InputMedia;
- stickerSet#eeb46f27 flags:# archived:flags.1?true official:flags.2?true masks:flags.3?true animated:flags.5?true installed_date:flags.0?int id:long access_hash:long title:string short_name:string thumb:flags.4?PhotoSize thumb_dc_id:flags.4?int count:int hash:int = StickerSet;
+ stickerSet#40e237a8 flags:# archived:flags.1?true official:flags.2?true masks:flags.3?true animated:flags.5?true installed_date:flags.0?int id:long access_hash:long title:string short_name:string thumbs:flags.4?Vector<PhotoSize> thumb_dc_id:flags.4?int count:int hash:int = StickerSet;
- updateBotInlineQuery#54826690 flags:# query_id:long user_id:int query:string geo:flags.0?GeoPoint offset:string = Update;
+ updateBotInlineQuery#3f2038db flags:# query_id:long user_id:int query:string geo:flags.0?GeoPoint peer_type:flags.1?InlineQueryPeerType offset:string = Update;
```

[`channel`](../../constructor/channel/README.md) , [`channelAdminLogEventsFilter`](../../constructor/channelAdminLogEventsFilter/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`chat`](../../constructor/chat/README.md) , [`chatAdminRights`](../../constructor/chatAdminRights/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`stickerSet`](../../constructor/stickerSet/README.md) , [`updateBotInlineQuery`](../../constructor/updateBotInlineQuery/README.md)

## Types `+6`

### Added 6

[`GroupCall`](../../type/GroupCall/README.md) , [`GroupCallParticipant`](../../type/GroupCallParticipant/README.md) , [`InlineQueryPeerType`](../../type/InlineQueryPeerType/README.md) , [`InputGroupCall`](../../type/InputGroupCall/README.md) , [`phone.GroupCall`](../../type/phone.GroupCall/README.md) , [`phone.GroupParticipants`](../../type/phone.GroupParticipants/README.md)
