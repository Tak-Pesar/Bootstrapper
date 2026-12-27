[Overview](../../README.md) / [Layers](../../layers.md) / Layer 158

# Layer 158

Compared with layer 157

* Date : 2023-04-11
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/c3f20c59b59a27c89b06338e1aeacd357e1b9c1f/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 157](../../layer/157/README.md)
* Next : [Layer 159](../../layer/159/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/158/](https://tl.liveproto.dev/layer/158/)

Layer 157 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Methods `+14 ~5`

### Added 14

```diff
+ bots.reorderUsernames#9709b1c2 bot:InputUser order:Vector<string> = Bool;
+ bots.toggleUsername#53ca973 bot:InputUser username:string active:Bool = Bool;
+ chatlists.checkChatlistInvite#41c10fff slug:string = chatlists.ChatlistInvite;
+ chatlists.deleteExportedInvite#719c5c5e chatlist:InputChatlist slug:string = Bool;
+ chatlists.editExportedInvite#653db63d flags:# chatlist:InputChatlist slug:string title:flags.1?string peers:flags.2?Vector<InputPeer> = ExportedChatlistInvite;
+ chatlists.exportChatlistInvite#8472478e chatlist:InputChatlist title:string peers:Vector<InputPeer> = chatlists.ExportedChatlistInvite;
+ chatlists.getChatlistUpdates#89419521 chatlist:InputChatlist = chatlists.ChatlistUpdates;
+ chatlists.getExportedInvites#ce03da83 chatlist:InputChatlist = chatlists.ExportedInvites;
+ chatlists.getLeaveChatlistSuggestions#fdbcd714 chatlist:InputChatlist = Vector<Peer>;
+ chatlists.hideChatlistUpdates#66e486fb chatlist:InputChatlist = Bool;
+ chatlists.joinChatlistInvite#a6b1e39a slug:string peers:Vector<InputPeer> = Updates;
+ chatlists.joinChatlistUpdates#e089f8f5 chatlist:InputChatlist peers:Vector<InputPeer> = Updates;
+ chatlists.leaveChatlist#74fae13a chatlist:InputChatlist peers:Vector<InputPeer> = Updates;
+ messages.setChatWallPaper#8ffacae1 flags:# peer:InputPeer wallpaper:flags.0?InputWallPaper settings:flags.2?WallPaperSettings id:flags.1?int = Updates;
```

[`bots.reorderUsernames`](../../method/bots.reorderUsernames/README.md) , [`bots.toggleUsername`](../../method/bots.toggleUsername/README.md) , [`chatlists.checkChatlistInvite`](../../method/chatlists.checkChatlistInvite/README.md) , [`chatlists.deleteExportedInvite`](../../method/chatlists.deleteExportedInvite/README.md) , [`chatlists.editExportedInvite`](../../method/chatlists.editExportedInvite/README.md) , [`chatlists.exportChatlistInvite`](../../method/chatlists.exportChatlistInvite/README.md) , [`chatlists.getChatlistUpdates`](../../method/chatlists.getChatlistUpdates/README.md) , [`chatlists.getExportedInvites`](../../method/chatlists.getExportedInvites/README.md) , [`chatlists.getLeaveChatlistSuggestions`](../../method/chatlists.getLeaveChatlistSuggestions/README.md) , [`chatlists.hideChatlistUpdates`](../../method/chatlists.hideChatlistUpdates/README.md) , [`chatlists.joinChatlistInvite`](../../method/chatlists.joinChatlistInvite/README.md) , [`chatlists.joinChatlistUpdates`](../../method/chatlists.joinChatlistUpdates/README.md) , [`chatlists.leaveChatlist`](../../method/chatlists.leaveChatlist/README.md) , [`messages.setChatWallPaper`](../../method/messages.setChatWallPaper/README.md)

### Changed 5

```diff
- account.uploadWallPaper#dd853661 file:InputFile mime_type:string settings:WallPaperSettings = WallPaper;
+ account.uploadWallPaper#e39a8f03 flags:# for_chat:flags.0?true file:InputFile mime_type:string settings:WallPaperSettings = WallPaper;
- bots.getBotInfo#75ec12e6 lang_code:string = Vector<string>;
+ bots.getBotInfo#dcd914fd flags:# bot:flags.0?InputUser lang_code:string = bots.BotInfo;
- bots.setBotInfo#a365df7a flags:# lang_code:string about:flags.0?string description:flags.1?string = Bool;
+ bots.setBotInfo#10cf3123 flags:# bot:flags.2?InputUser lang_code:string name:flags.3?string about:flags.0?string description:flags.1?string = Bool;
- photos.updateProfilePhoto#1c3d5956 flags:# fallback:flags.0?true id:InputPhoto = photos.Photo;
+ photos.updateProfilePhoto#9e82039 flags:# fallback:flags.0?true bot:flags.1?InputUser id:InputPhoto = photos.Photo;
- photos.uploadProfilePhoto#93c9a51 flags:# fallback:flags.3?true file:flags.0?InputFile video:flags.1?InputFile video_start_ts:flags.2?double video_emoji_markup:flags.4?VideoSize = photos.Photo;
+ photos.uploadProfilePhoto#388a3b5 flags:# fallback:flags.3?true bot:flags.5?InputUser file:flags.0?InputFile video:flags.1?InputFile video_start_ts:flags.2?double video_emoji_markup:flags.4?VideoSize = photos.Photo;
```

[`account.uploadWallPaper`](../../method/account.uploadWallPaper/README.md) , [`bots.getBotInfo`](../../method/bots.getBotInfo/README.md) , [`bots.setBotInfo`](../../method/bots.setBotInfo/README.md) , [`photos.updateProfilePhoto`](../../method/photos.updateProfilePhoto/README.md) , [`photos.uploadProfilePhoto`](../../method/photos.uploadProfilePhoto/README.md)

## Constructors `+12 ~3`

### Added 12

```diff
+ bots.botInfo#e8a775b0 name:string about:string description:string = bots.BotInfo;
+ chatlists.chatlistInvite#1dcd839d flags:# title:string emoticon:flags.0?string peers:Vector<Peer> chats:Vector<Chat> users:Vector<User> = chatlists.ChatlistInvite;
+ chatlists.chatlistInviteAlready#fa87f659 filter_id:int missing_peers:Vector<Peer> already_peers:Vector<Peer> chats:Vector<Chat> users:Vector<User> = chatlists.ChatlistInvite;
+ chatlists.chatlistUpdates#93bd878d missing_peers:Vector<Peer> chats:Vector<Chat> users:Vector<User> = chatlists.ChatlistUpdates;
+ chatlists.exportedChatlistInvite#10e6e3a6 filter:DialogFilter invite:ExportedChatlistInvite = chatlists.ExportedChatlistInvite;
+ chatlists.exportedInvites#10ab6dc7 invites:Vector<ExportedChatlistInvite> chats:Vector<Chat> users:Vector<User> = chatlists.ExportedInvites;
+ dialogFilterChatlist#d64a04a8 flags:# has_my_invites:flags.26?true id:int title:string emoticon:flags.25?string pinned_peers:Vector<InputPeer> include_peers:Vector<InputPeer> = DialogFilter;
+ exportedChatlistInvite#c5181ac flags:# title:string url:string peers:Vector<Peer> = ExportedChatlistInvite;
+ inlineQueryPeerTypeBotPM#e3b2d0c = InlineQueryPeerType;
+ inputChatlistDialogFilter#f3e0da33 filter_id:int = InputChatlist;
+ messageActionSetChatWallPaper#bc44a927 wallpaper:WallPaper = MessageAction;
+ messageActionSetSameChatWallPaper#c0787d6d wallpaper:WallPaper = MessageAction;
```

[`bots.botInfo`](../../constructor/bots.botInfo/README.md) , [`chatlists.chatlistInvite`](../../constructor/chatlists.chatlistInvite/README.md) , [`chatlists.chatlistInviteAlready`](../../constructor/chatlists.chatlistInviteAlready/README.md) , [`chatlists.chatlistUpdates`](../../constructor/chatlists.chatlistUpdates/README.md) , [`chatlists.exportedChatlistInvite`](../../constructor/chatlists.exportedChatlistInvite/README.md) , [`chatlists.exportedInvites`](../../constructor/chatlists.exportedInvites/README.md) , [`dialogFilterChatlist`](../../constructor/dialogFilterChatlist/README.md) , [`exportedChatlistInvite`](../../constructor/exportedChatlistInvite/README.md) , [`inlineQueryPeerTypeBotPM`](../../constructor/inlineQueryPeerTypeBotPM/README.md) , [`inputChatlistDialogFilter`](../../constructor/inputChatlistDialogFilter/README.md) , [`messageActionSetChatWallPaper`](../../constructor/messageActionSetChatWallPaper/README.md)

### Changed 3

```diff
- channelAdminLogEventActionParticipantJoinByInvite#5cdada77 invite:ExportedChatInvite = ChannelAdminLogEventAction;
+ channelAdminLogEventActionParticipantJoinByInvite#fe9fc158 flags:# via_chatlist:flags.0?true invite:ExportedChatInvite = ChannelAdminLogEventAction;
- keyboardButtonSwitchInline#568a748 flags:# same_peer:flags.0?true text:string query:string = KeyboardButton;
+ keyboardButtonSwitchInline#93b9fbb5 flags:# same_peer:flags.0?true text:string query:string peer_types:flags.1?Vector<InlineQueryPeerType> = KeyboardButton;
- userFull#f8d32aed flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true translations_disabled:flags.23?true id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights premium_gifts:flags.19?Vector<PremiumGiftOption> = UserFull;
+ userFull#93eadb53 flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true translations_disabled:flags.23?true id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights premium_gifts:flags.19?Vector<PremiumGiftOption> wallpaper:flags.24?WallPaper = UserFull;
```

[`channelAdminLogEventActionParticipantJoinByInvite`](../../constructor/channelAdminLogEventActionParticipantJoinByInvite/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Types `+7`

### Added 7

[`bots.BotInfo`](../../type/bots.BotInfo/README.md) , [`chatlists.ChatlistInvite`](../../type/chatlists.ChatlistInvite/README.md) , [`chatlists.ChatlistUpdates`](../../type/chatlists.ChatlistUpdates/README.md) , [`chatlists.ExportedChatlistInvite`](../../type/chatlists.ExportedChatlistInvite/README.md) , [`chatlists.ExportedInvites`](../../type/chatlists.ExportedInvites/README.md) , [`ExportedChatlistInvite`](../../type/ExportedChatlistInvite/README.md) , [`InputChatlist`](../../type/InputChatlist/README.md)
