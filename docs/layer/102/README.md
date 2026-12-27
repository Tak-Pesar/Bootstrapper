[Overview](../../README.md) / [Layers](../../layers.md) / Layer 102

# Layer 102

Compared with layer 101

* Date : 2019-06-21
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/14b82698f8b17ae7ca2ae8c87c618cf06791fbdf/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 101](../../layer/101/README.md)
* Next : [Layer 103](../../layer/103/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/102/](https://tl.liveproto.dev/layer/102/)

## Methods `+8 ~4 -5`

### Added 8

```diff
+ channels.editCreator#8f38cd1f channel:InputChannel user_id:InputUser password:InputCheckPasswordSRP = Updates;
+ channels.editLocation#58e63f6d channel:InputChannel geo_point:InputGeoPoint address:string = Bool;
+ contacts.acceptContact#f831a20f id:InputUser = Updates;
+ contacts.addContact#e8f463d0 flags:# add_phone_privacy_exception:flags.0?true id:InputUser first_name:string last_name:string phone:string = Updates;
+ contacts.getLocated#a356056 geo_point:InputGeoPoint = Updates;
+ contest.saveDeveloperInfo#9a5f6e95 vk_id:int name:string phone_number:string age:int city:string = Bool;
+ messages.hidePeerSettingsBar#4facb138 peer:InputPeer = Bool;
+ req_pq#60469778 nonce:int128 = ResPQ;
```

[`channels.editLocation`](../../method/channels.editLocation/README.md) , [`contacts.acceptContact`](../../method/contacts.acceptContact/README.md) , [`contacts.addContact`](../../method/contacts.addContact/README.md) , [`contacts.getLocated`](../../method/contacts.getLocated/README.md) , [`messages.hidePeerSettingsBar`](../../method/messages.hidePeerSettingsBar/README.md) , [`req_pq`](../../method/req_pq/README.md)

### Changed 4

```diff
- channels.createChannel#f4893d7f flags:# broadcast:flags.0?true megagroup:flags.1?true title:string about:string = Updates;
+ channels.createChannel#3d5fb10f flags:# broadcast:flags.0?true megagroup:flags.1?true title:string about:string geo_point:flags.2?InputGeoPoint address:flags.2?string = Updates;
- channels.getAdminedPublicChannels#8d8d82d7 = messages.Chats;
+ channels.getAdminedPublicChannels#f8b036af flags:# by_location:flags.0?true check_limit:flags.1?true = messages.Chats;
- contacts.deleteContacts#59ab389e id:Vector<InputUser> = Bool;
+ contacts.deleteContacts#96a0e00 id:Vector<InputUser> = Updates;
- messages.searchGlobal#f79c611 q:string offset_rate:int offset_peer:InputPeer offset_id:int limit:int = messages.Messages;
+ messages.searchGlobal#bf7225a4 flags:# folder_id:flags.0?int q:string offset_rate:int offset_peer:InputPeer offset_id:int limit:int = messages.Messages;
```

[`channels.createChannel`](../../method/channels.createChannel/README.md) , [`channels.getAdminedPublicChannels`](../../method/channels.getAdminedPublicChannels/README.md) , [`contacts.deleteContacts`](../../method/contacts.deleteContacts/README.md) , [`messages.searchGlobal`](../../method/messages.searchGlobal/README.md)

### Removed 5

```diff
- contacts.deleteContact#8e953744 id:InputUser = contacts.Link;
- http_wait#9299359f max_delay:int wait_after:int max_wait:int = HttpWait;
- messages.hideReportSpam#a8f1709b peer:InputPeer = Bool;
- wallet.getKeySecretSalt#b57f346 revoke:Bool = wallet.KeySecretSalt;
- wallet.sendLiteRequest#e2c9d33e body:bytes = wallet.LiteResponse;
```

## Constructors `+12 ~5 -9`

### Added 12

```diff
+ auth.checkedPhone#811ea28e phone_registered:Bool = auth.CheckedPhone;
+ channelAdminLogEventActionChangeLocation#e6b76ae prev_value:ChannelLocation new_value:ChannelLocation = ChannelAdminLogEventAction;
+ channelLocation#209b82db geo_point:GeoPoint address:string = ChannelLocation;
+ channelLocationEmpty#bfb5ad8b = ChannelLocation;
+ http_wait#9299359f max_delay:int wait_after:int max_wait:int = HttpWait;
+ inputReportReasonGeoIrrelevant#dbd4feed = ReportReason;
+ null#56730bcc = Null;
+ p_q_inner_data#83c95aec pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 = P_Q_inner_data;
+ p_q_inner_data_temp#3c6a84d4 pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 expires_in:int = P_Q_inner_data;
+ peerLocated#ca461b5d peer:Peer expires:int distance:int = PeerLocated;
+ updatePeerLocated#b4afcfb0 peers:Vector<PeerLocated> = Update;
+ updatePeerSettings#6a7e7366 peer:Peer settings:PeerSettings = Update;
```

[`channelAdminLogEventActionChangeLocation`](../../constructor/channelAdminLogEventActionChangeLocation/README.md) , [`channelLocation`](../../constructor/channelLocation/README.md) , [`channelLocationEmpty`](../../constructor/channelLocationEmpty/README.md) , [`http_wait`](../../constructor/http_wait/README.md) , [`inputReportReasonGeoIrrelevant`](../../constructor/inputReportReasonGeoIrrelevant/README.md) , [`null`](../../constructor/null/README.md) , [`p_q_inner_data`](../../constructor/p_q_inner_data/README.md) , [`p_q_inner_data_temp`](../../constructor/p_q_inner_data_temp/README.md) , [`peerLocated`](../../constructor/peerLocated/README.md) , [`updatePeerLocated`](../../constructor/updatePeerLocated/README.md) , [`updatePeerSettings`](../../constructor/updatePeerSettings/README.md)

### Changed 5

```diff
- channelFull#9882e516 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_view_stats:flags.12?true id:int about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?int migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.13?int pts:int = ChatFull;
+ channelFull#10916653 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_view_stats:flags.12?true can_set_location:flags.16?true id:int about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?int migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?int location:flags.15?ChannelLocation pts:int = ChatFull;
- help.appUpdate#1da7158f flags:# can_not_skip:flags.0?true id:int version:string text:string entities:Vector<MessageEntity> document:flags.1?Document url:flags.2?string = help.AppUpdate;
+ help.appUpdate#1da7158f flags:# popup:flags.0?true id:int version:string text:string entities:Vector<MessageEntity> document:flags.1?Document url:flags.2?string = help.AppUpdate;
- message#44f9b43d flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true legacy:flags.19?true id:int from_id:flags.8?int to_id:Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?int reply_to_msg_id:flags.3?int date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long = Message;
+ message#44f9b43d flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true from_scheduled:flags.18?true legacy:flags.19?true id:int from_id:flags.8?int to_id:Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?int reply_to_msg_id:flags.3?int date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long = Message;
- peerSettings#818426cd flags:# report_spam:flags.0?true = PeerSettings;
+ peerSettings#818426cd flags:# report_spam:flags.0?true add_contact:flags.1?true block_contact:flags.2?true share_contact:flags.3?true need_contacts_exception:flags.4?true report_geo:flags.5?true = PeerSettings;
- userFull#745559cc flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true user:User about:flags.1?string link:contacts.Link profile_photo:flags.2?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int = UserFull;
+ userFull#edf17c12 flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true user:User about:flags.1?string settings:PeerSettings profile_photo:flags.2?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int = UserFull;
```

[`channelFull`](../../constructor/channelFull/README.md) , [`help.appUpdate`](../../constructor/help.appUpdate/README.md) , [`message`](../../constructor/message/README.md) , [`peerSettings`](../../constructor/peerSettings/README.md) , [`userFull`](../../constructor/userFull/README.md)

### Removed 9

```diff
- bind_auth_key_inner#75a3f765 nonce:long temp_auth_key_id:long perm_auth_key_id:long temp_session_id:long expires_at:int
= BindAuthKeyInner;
- contactLinkContact#d502c2d0 = ContactLink;
- contactLinkNone#feedd3ad = ContactLink;
- contactLinkUnknown#5f4f9247 = ContactLink;
- contacts.link#3ace484c my_link:ContactLink foreign_link:ContactLink user:User = contacts.Link;
- gzip_packed#3072cfa1 packed_data:string = GzipPacked;
- updateContactLink#9d2e67c5 user_id:int my_link:ContactLink foreign_link:ContactLink = Update;
- wallet.liteResponse#764386d7 response:bytes = wallet.LiteResponse;
- wallet.secretSalt#dd484d64 salt:bytes = wallet.KeySecretSalt;
```

[`bind_auth_key_inner`](../../constructor/bind_auth_key_inner/README.md)

## Types `+5 -6`

### Added 5

`auth.CheckedPhone`

[`ChannelLocation`](../../type/ChannelLocation/README.md) , [`HttpWait`](../../type/HttpWait/README.md) , [`Null`](../../type/Null/README.md) , [`PeerLocated`](../../type/PeerLocated/README.md)

### Removed 6

`ContactLink` , `contacts.Link` , `GzipPacked` , `wallet.KeySecretSalt` , `wallet.LiteResponse`

[`BindAuthKeyInner`](../../type/BindAuthKeyInner/README.md)
