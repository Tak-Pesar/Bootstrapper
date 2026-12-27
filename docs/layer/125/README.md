[Overview](../../README.md) / [Layers](../../layers.md) / Layer 125

# Layer 125

Compared with layer 124

* Date : 2021-03-17
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/0684db9bd8a0cf4df28da4ff462b03cf99464d64/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 124](../../layer/124/README.md)
* Next : [Layer 126](../../layer/126/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/125/](https://tl.liveproto.dev/layer/125/)

## Methods `+7 ~5 -1`

### Added 7

```diff
+ messages.checkHistoryImportPeer#5dc60f03 peer:InputPeer = messages.CheckedHistoryImportPeer;
+ messages.getExportedChatInvite#73746f5c peer:InputPeer link:string = messages.ExportedChatInvite;
+ phone.editGroupCallParticipant#d975eb80 flags:# muted:flags.0?true call:InputGroupCall participant:InputPeer volume:flags.1?int raise_hand:flags.2?Bool = Updates;
+ phone.editGroupCallTitle#1ca6ac0a call:InputGroupCall title:string = Updates;
+ phone.exportGroupCallInvite#e6aa647f flags:# can_self_unmute:flags.0?true call:InputGroupCall = phone.ExportedGroupCallInvite;
+ phone.getGroupCallJoinAs#ef7c213a peer:InputPeer = phone.JoinAsPeers;
+ phone.toggleGroupCallRecord#c02a66d7 flags:# start:flags.0?true call:InputGroupCall title:flags.1?string = Updates;
```

[`messages.checkHistoryImportPeer`](../../method/messages.checkHistoryImportPeer/README.md) , [`messages.getExportedChatInvite`](../../method/messages.getExportedChatInvite/README.md) , [`phone.editGroupCallParticipant`](../../method/phone.editGroupCallParticipant/README.md) , [`phone.editGroupCallTitle`](../../method/phone.editGroupCallTitle/README.md) , [`phone.exportGroupCallInvite`](../../method/phone.exportGroupCallInvite/README.md) , [`phone.getGroupCallJoinAs`](../../method/phone.getGroupCallJoinAs/README.md) , [`phone.toggleGroupCallRecord`](../../method/phone.toggleGroupCallRecord/README.md)

### Changed 5

```diff
- messages.acceptUrlAuth#f729ea98 flags:# write_allowed:flags.0?true peer:InputPeer msg_id:int button_id:int = UrlAuthResult;
+ messages.acceptUrlAuth#b12c7125 flags:# write_allowed:flags.0?true peer:flags.1?InputPeer msg_id:flags.1?int button_id:flags.1?int url:flags.2?string = UrlAuthResult;
- messages.requestUrlAuth#e33f5613 peer:InputPeer msg_id:int button_id:int = UrlAuthResult;
+ messages.requestUrlAuth#198fb446 flags:# peer:flags.1?InputPeer msg_id:flags.1?int button_id:flags.1?int url:flags.2?string = UrlAuthResult;
- phone.getGroupParticipants#c9f1d285 call:InputGroupCall ids:Vector<int> sources:Vector<int> offset:string limit:int = phone.GroupParticipants;
+ phone.getGroupParticipants#c558d8ab call:InputGroupCall ids:Vector<InputPeer> sources:Vector<int> offset:string limit:int = phone.GroupParticipants;
- phone.joinGroupCall#5f9c8e62 flags:# muted:flags.0?true call:InputGroupCall params:DataJSON = Updates;
+ phone.joinGroupCall#b132ff7b flags:# muted:flags.0?true call:InputGroupCall join_as:InputPeer invite_hash:flags.1?string params:DataJSON = Updates;
- phone.toggleGroupCallSettings#74bbb43d flags:# call:InputGroupCall join_muted:flags.0?Bool = Updates;
+ phone.toggleGroupCallSettings#74bbb43d flags:# reset_invite_hash:flags.1?true call:InputGroupCall join_muted:flags.0?Bool = Updates;
```

[`messages.acceptUrlAuth`](../../method/messages.acceptUrlAuth/README.md) , [`messages.requestUrlAuth`](../../method/messages.requestUrlAuth/README.md) , [`phone.getGroupParticipants`](../../method/phone.getGroupParticipants/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md) , [`phone.toggleGroupCallSettings`](../../method/phone.toggleGroupCallSettings/README.md)

### Removed 1

```diff
- phone.editGroupCallMember#a5e76cd8 flags:# muted:flags.0?true call:InputGroupCall user_id:InputUser volume:flags.1?int = Updates;
```

## Constructors `+4 ~11`

### Added 4

```diff
+ inputGroupCallStream#bba51639 call:InputGroupCall time_ms:long scale:int = InputFileLocation;
+ messages.checkedHistoryImportPeer#a24de717 confirm_text:string = messages.CheckedHistoryImportPeer;
+ phone.exportedGroupCallInvite#204bd158 link:string = phone.ExportedGroupCallInvite;
+ phone.joinAsPeers#afe5623f peers:Vector<Peer> chats:Vector<Chat> users:Vector<User> = phone.JoinAsPeers;
```

[`inputGroupCallStream`](../../constructor/inputGroupCallStream/README.md) , [`messages.checkedHistoryImportPeer`](../../constructor/messages.checkedHistoryImportPeer/README.md) , [`phone.exportedGroupCallInvite`](../../constructor/phone.exportedGroupCallInvite/README.md) , [`phone.joinAsPeers`](../../constructor/phone.joinAsPeers/README.md)

### Changed 11

```diff
- channelFull#2548c037 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true id:int about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?int migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?int location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> = ChatFull;
+ channelFull#548c3f93 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_set_location:flags.16?true has_scheduled:flags.19?true can_view_stats:flags.20?true blocked:flags.22?true id:int about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:flags.23?ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?int migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?int location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int call:flags.21?InputGroupCall ttl_period:flags.24?int pending_suggestions:flags.25?Vector<string> groupcall_default_join_as:flags.26?Peer = ChatFull;
- chatFull#f06c4018 flags:# can_set_username:flags.7?true has_scheduled:flags.8?true id:int about:string participants:ChatParticipants chat_photo:flags.2?Photo notify_settings:PeerNotifySettings exported_invite:flags.13?ExportedChatInvite bot_info:flags.3?Vector<BotInfo> pinned_msg_id:flags.6?int folder_id:flags.11?int call:flags.12?InputGroupCall ttl_period:flags.14?int = ChatFull;
+ chatFull#8a1e2983 flags:# can_set_username:flags.7?true has_scheduled:flags.8?true id:int about:string participants:ChatParticipants chat_photo:flags.2?Photo notify_settings:PeerNotifySettings exported_invite:flags.13?ExportedChatInvite bot_info:flags.3?Vector<BotInfo> pinned_msg_id:flags.6?int folder_id:flags.11?int call:flags.12?InputGroupCall ttl_period:flags.14?int groupcall_default_join_as:flags.15?Peer = ChatFull;
- groupCall#55903081 flags:# join_muted:flags.1?true can_change_join_muted:flags.2?true id:long access_hash:long participants_count:int params:flags.0?DataJSON version:int = GroupCall;
+ groupCall#c0c2052e flags:# join_muted:flags.1?true can_change_join_muted:flags.2?true join_date_asc:flags.6?true id:long access_hash:long participants_count:int params:flags.0?DataJSON title:flags.3?string stream_dc_id:flags.4?int record_start_date:flags.5?int version:int = GroupCall;
- groupCallParticipant#64c62a15 flags:# muted:flags.0?true left:flags.1?true can_self_unmute:flags.2?true just_joined:flags.4?true versioned:flags.5?true min:flags.8?true muted_by_you:flags.9?true volume_by_admin:flags.10?true user_id:int date:int active_date:flags.3?int source:int volume:flags.7?int = GroupCallParticipant;
+ groupCallParticipant#19adba89 flags:# muted:flags.0?true left:flags.1?true can_self_unmute:flags.2?true just_joined:flags.4?true versioned:flags.5?true min:flags.8?true muted_by_you:flags.9?true volume_by_admin:flags.10?true self:flags.12?true peer:Peer date:int active_date:flags.3?int source:int volume:flags.7?int about:flags.11?string raise_hand_rating:flags.13?long = GroupCallParticipant;
- phone.groupCall#66ab0bfc call:GroupCall participants:Vector<GroupCallParticipant> participants_next_offset:string users:Vector<User> = phone.GroupCall;
+ phone.groupCall#9e727aad call:GroupCall participants:Vector<GroupCallParticipant> participants_next_offset:string chats:Vector<Chat> users:Vector<User> = phone.GroupCall;
- phone.groupParticipants#9cfeb92d count:int participants:Vector<GroupCallParticipant> next_offset:string users:Vector<User> version:int = phone.GroupParticipants;
+ phone.groupParticipants#f47751b6 count:int participants:Vector<GroupCallParticipant> next_offset:string chats:Vector<Chat> users:Vector<User> version:int = phone.GroupParticipants;
- updateBotStopped#30ec6ebc user_id:int stopped:Bool qts:int = Update;
+ updateBotStopped#7f9488a user_id:int date:int stopped:Bool qts:int = Update;
- updateChannelParticipant#65d2b464 flags:# channel_id:int date:int user_id:int prev_participant:flags.0?ChannelParticipant new_participant:flags.1?ChannelParticipant qts:int = Update;
+ updateChannelParticipant#7fecb1ec flags:# channel_id:int date:int actor_id:int user_id:int prev_participant:flags.0?ChannelParticipant new_participant:flags.1?ChannelParticipant invite:flags.2?ExportedChatInvite qts:int = Update;
- updateChannelUserTyping#ff2abe9f flags:# channel_id:int top_msg_id:flags.0?int user_id:int action:SendMessageAction = Update;
+ updateChannelUserTyping#6b171718 flags:# channel_id:int top_msg_id:flags.0?int from_id:Peer action:SendMessageAction = Update;
- updateChatParticipant#609a6ed4 flags:# chat_id:int date:int user_id:int prev_participant:flags.0?ChatParticipant new_participant:flags.1?ChatParticipant qts:int = Update;
+ updateChatParticipant#f3b3781f flags:# chat_id:int date:int actor_id:int user_id:int prev_participant:flags.0?ChatParticipant new_participant:flags.1?ChatParticipant invite:flags.2?ExportedChatInvite qts:int = Update;
- updateChatUserTyping#9a65ea1f chat_id:int user_id:int action:SendMessageAction = Update;
+ updateChatUserTyping#86cadb6c chat_id:int from_id:Peer action:SendMessageAction = Update;
```

[`channelFull`](../../constructor/channelFull/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`groupCall`](../../constructor/groupCall/README.md) , [`groupCallParticipant`](../../constructor/groupCallParticipant/README.md) , [`phone.groupCall`](../../constructor/phone.groupCall/README.md) , [`phone.groupParticipants`](../../constructor/phone.groupParticipants/README.md) , [`updateBotStopped`](../../constructor/updateBotStopped/README.md) , [`updateChannelParticipant`](../../constructor/updateChannelParticipant/README.md) , [`updateChannelUserTyping`](../../constructor/updateChannelUserTyping/README.md) , [`updateChatParticipant`](../../constructor/updateChatParticipant/README.md) , [`updateChatUserTyping`](../../constructor/updateChatUserTyping/README.md)

## Types `+3`

### Added 3

[`messages.CheckedHistoryImportPeer`](../../type/messages.CheckedHistoryImportPeer/README.md) , [`phone.ExportedGroupCallInvite`](../../type/phone.ExportedGroupCallInvite/README.md) , [`phone.JoinAsPeers`](../../type/phone.JoinAsPeers/README.md)
