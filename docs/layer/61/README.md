[Overview](../../README.md) / [Layers](../../layers.md) / Layer 61

# Layer 61

Compared with layer 59

* Date : 2016-12-30
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/85b434bee4758ada2c9ba095faaba82bf06036db/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 59](../../layer/59/README.md)
* Next : [Layer 62](../../layer/62/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/61/](https://tl.liveproto.dev/layer/61/)

## Methods `+7 ~4`

### Added 7

```diff
+ messages.getPinnedDialogs#e254d64e = messages.PeerDialogs;
+ messages.reorderPinnedDialogs#959ff644 flags:# force:flags.0?true order:Vector<InputPeer> = Bool;
+ messages.toggleDialogPin#3289be6a flags:# pinned:flags.0?true peer:InputPeer = Bool;
+ phone.acceptCall#220f0b20 peer:InputPhoneCall g_b:bytes key_fingerprint:long protocol:PhoneCallProtocol = phone.PhoneCall;
+ phone.discardCall#5dfbcddc peer:InputPhoneCall duration:int reason:PhoneCallDiscardReason connection_id:long = Bool;
+ phone.receivedCall#17d54f61 peer:InputPhoneCall = Bool;
+ phone.requestCall#a41aa5e4 user_id:InputUser random_id:int g_a:bytes protocol:PhoneCallProtocol = phone.PhoneCall;
```

[`messages.getPinnedDialogs`](../../method/messages.getPinnedDialogs/README.md) , [`messages.reorderPinnedDialogs`](../../method/messages.reorderPinnedDialogs/README.md) , [`messages.toggleDialogPin`](../../method/messages.toggleDialogPin/README.md) , [`phone.acceptCall`](../../method/phone.acceptCall/README.md) , [`phone.discardCall`](../../method/phone.discardCall/README.md) , [`phone.receivedCall`](../../method/phone.receivedCall/README.md) , [`phone.requestCall`](../../method/phone.requestCall/README.md)

### Changed 4

```diff
- messages.getDialogs#6b47f94d offset_date:int offset_id:int offset_peer:InputPeer limit:int = messages.Dialogs;
+ messages.getDialogs#191ba9c5 flags:# exclude_pinned:flags.0?true offset_date:int offset_id:int offset_peer:InputPeer limit:int = messages.Dialogs;
- messages.getWebPage#61203e2 id:long hash:int = WebPage;
+ messages.getWebPage#32ca8f91 url:string hash:int = WebPage;
- messages.setGameScore#8ef8ecc0 flags:# edit_message:flags.0?true peer:InputPeer id:int user_id:InputUser score:int = Updates;
+ messages.setGameScore#8ef8ecc0 flags:# edit_message:flags.0?true force:flags.1?true peer:InputPeer id:int user_id:InputUser score:int = Updates;
- messages.setInlineGameScore#15ad9f64 flags:# edit_message:flags.0?true id:InputBotInlineMessageID user_id:InputUser score:int = Bool;
+ messages.setInlineGameScore#15ad9f64 flags:# edit_message:flags.0?true force:flags.1?true id:InputBotInlineMessageID user_id:InputUser score:int = Bool;
```

[`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.getWebPage`](../../method/messages.getWebPage/README.md) , [`messages.setGameScore`](../../method/messages.setGameScore/README.md) , [`messages.setInlineGameScore`](../../method/messages.setInlineGameScore/README.md)

## Constructors `+21 ~10 -3`

### Added 21

```diff
+ inputPhoneCall#1e36fded id:long access_hash:long = InputPhoneCall;
+ inputPrivacyKeyPhoneCall#fabadc5f = InputPrivacyKey;
+ pageBlockAnchor#ce0d37b0 name:string = PageBlock;
+ pageBlockCollage#8b31c4f items:Vector<PageBlock> caption:RichText = PageBlock;
+ pageBlockUnsupported#13567e8a = PageBlock;
+ phone.phoneCall#ec82e140 phone_call:PhoneCall users:Vector<User> = phone.PhoneCall;
+ phoneCall#ffe6ab67 id:long access_hash:long date:int admin_id:int participant_id:int g_a_or_b:bytes key_fingerprint:long protocol:PhoneCallProtocol connection:PhoneConnection alternative_connections:Vector<PhoneConnection> start_date:int = PhoneCall;
+ phoneCallDiscarded#50ca4de1 flags:# id:long reason:flags.0?PhoneCallDiscardReason duration:flags.1?int = PhoneCall;
+ phoneCallDiscardReasonBusy#faf7e8c9 = PhoneCallDiscardReason;
+ phoneCallDiscardReasonDisconnect#e095c1a0 = PhoneCallDiscardReason;
+ phoneCallDiscardReasonHangup#57adc690 = PhoneCallDiscardReason;
+ phoneCallDiscardReasonMissed#85e42301 = PhoneCallDiscardReason;
+ phoneCallEmpty#5366c915 id:long = PhoneCall;
+ phoneCallProtocol#a2bb35cb flags:# udp_p2p:flags.0?true udp_reflector:flags.1?true min_layer:int max_layer:int = PhoneCallProtocol;
+ phoneCallRequested#6c448ae8 id:long access_hash:long date:int admin_id:int participant_id:int g_a:bytes protocol:PhoneCallProtocol = PhoneCall;
+ phoneCallWaiting#1b8f4ad1 flags:# id:long access_hash:long date:int admin_id:int participant_id:int protocol:PhoneCallProtocol receive_date:flags.0?int = PhoneCall;
+ phoneConnection#9d4c17c0 id:long ip:string ipv6:string port:int peer_tag:bytes = PhoneConnection;
+ privacyKeyPhoneCall#3d662b7b = PrivacyKey;
+ updateDialogPinned#d711a2cc flags:# pinned:flags.0?true peer:Peer = Update;
+ updatePhoneCall#ab0f6b1e phone_call:PhoneCall = Update;
+ updatePinnedDialogs#d8caf68d flags:# order:flags.0?Vector<Peer> = Update;
```

[`inputPhoneCall`](../../constructor/inputPhoneCall/README.md) , [`inputPrivacyKeyPhoneCall`](../../constructor/inputPrivacyKeyPhoneCall/README.md) , [`pageBlockAnchor`](../../constructor/pageBlockAnchor/README.md) , [`pageBlockCollage`](../../constructor/pageBlockCollage/README.md) , [`pageBlockUnsupported`](../../constructor/pageBlockUnsupported/README.md) , [`phone.phoneCall`](../../constructor/phone.phoneCall/README.md) , [`phoneCall`](../../constructor/phoneCall/README.md) , [`phoneCallDiscarded`](../../constructor/phoneCallDiscarded/README.md) , [`phoneCallDiscardReasonBusy`](../../constructor/phoneCallDiscardReasonBusy/README.md) , [`phoneCallDiscardReasonDisconnect`](../../constructor/phoneCallDiscardReasonDisconnect/README.md) , [`phoneCallDiscardReasonHangup`](../../constructor/phoneCallDiscardReasonHangup/README.md) , [`phoneCallDiscardReasonMissed`](../../constructor/phoneCallDiscardReasonMissed/README.md) , [`phoneCallEmpty`](../../constructor/phoneCallEmpty/README.md) , [`phoneCallProtocol`](../../constructor/phoneCallProtocol/README.md) , [`phoneCallRequested`](../../constructor/phoneCallRequested/README.md) , [`phoneCallWaiting`](../../constructor/phoneCallWaiting/README.md) , [`phoneConnection`](../../constructor/phoneConnection/README.md) , [`privacyKeyPhoneCall`](../../constructor/privacyKeyPhoneCall/README.md) , [`updateDialogPinned`](../../constructor/updateDialogPinned/README.md) , [`updatePhoneCall`](../../constructor/updatePhoneCall/README.md) , [`updatePinnedDialogs`](../../constructor/updatePinnedDialogs/README.md)

### Changed 10

```diff
- config#9a6b2e2a flags:# date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int rating_e_decay:int stickers_recent_limit:int tmp_sessions:flags.0?int disabled_features:Vector<DisabledFeature> = Config;
+ config#3af6fb5f flags:# phonecalls_enabled:flags.1?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int rating_e_decay:int stickers_recent_limit:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int disabled_features:Vector<DisabledFeature> = Config;
- dialog#66ffba14 flags:# peer:Peer top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int notify_settings:PeerNotifySettings pts:flags.0?int draft:flags.1?DraftMessage = Dialog;
+ dialog#66ffba14 flags:# pinned:flags.2?true peer:Peer top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int notify_settings:PeerNotifySettings pts:flags.0?int draft:flags.1?DraftMessage = Dialog;
- help.appChangelog#4668e6bd text:string = help.AppChangelog;
+ help.appChangelog#2a137e7c message:string media:MessageMedia entities:Vector<MessageEntity> = help.AppChangelog;
- messages.chatsSlice#78f69146 count:int chats:Vector<Chat> users:Vector<User> = messages.Chats;
+ messages.chatsSlice#9cd81144 count:int chats:Vector<Chat> = messages.Chats;
- pageBlockAuthorDate#3d5b64f2 author:string published_date:int = PageBlock;
+ pageBlockAuthorDate#baafe5e0 author:RichText published_date:int = PageBlock;
- pageBlockEmbed#36b0816 url:string w:int h:int caption:RichText = PageBlock;
+ pageBlockEmbed#cde200d1 flags:# full_width:flags.0?true allow_scrolling:flags.3?true url:flags.1?string html:flags.2?string poster_photo_id:flags.4?long w:int h:int caption:RichText = PageBlock;
- pageBlockEmbedPost#7ff81db7 flags:# author:string date:int caption:RichText url:string webpage_id:long text:flags.1?RichText medias:flags.2?Vector<EmbedPostMedia> author_photo_id:flags.3?long = PageBlock;
+ pageBlockEmbedPost#292c7be9 url:string webpage_id:long author_photo_id:long author:string date:int blocks:Vector<PageBlock> caption:RichText = PageBlock;
- pageBlockVideo#d9d71866 flags:# autoplay:flags.1?true loop:flags.2?true video_id:long caption:RichText = PageBlock;
+ pageBlockVideo#d9d71866 flags:# autoplay:flags.0?true loop:flags.1?true video_id:long caption:RichText = PageBlock;
- updateServiceNotification#382dd3e4 type:string message:string media:MessageMedia popup:Bool = Update;
+ updateServiceNotification#ebe46819 flags:# popup:flags.0?true inbox_date:flags.1?int type:string message:string media:MessageMedia entities:Vector<MessageEntity> = Update;
- userFull#f220f3f flags:# blocked:flags.0?true user:User about:flags.1?string link:contacts.Link profile_photo:flags.2?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo common_chats_count:int = UserFull;
+ userFull#f220f3f flags:# blocked:flags.0?true phone_calls_available:flags.4?true user:User about:flags.1?string link:contacts.Link profile_photo:flags.2?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo common_chats_count:int = UserFull;
```

[`config`](../../constructor/config/README.md) , [`dialog`](../../constructor/dialog/README.md) , [`messages.chatsSlice`](../../constructor/messages.chatsSlice/README.md) , [`pageBlockAuthorDate`](../../constructor/pageBlockAuthorDate/README.md) , [`pageBlockEmbed`](../../constructor/pageBlockEmbed/README.md) , [`pageBlockEmbedPost`](../../constructor/pageBlockEmbedPost/README.md) , [`pageBlockVideo`](../../constructor/pageBlockVideo/README.md) , [`updateServiceNotification`](../../constructor/updateServiceNotification/README.md) , [`userFull`](../../constructor/userFull/README.md)

### Removed 3

```diff
- embedPostPhoto#e31ee77 photo_id:long = EmbedPostMedia;
- embedPostVideo#a07f2d66 video_id:long = EmbedPostMedia;
- updateNewAuthorization#8f06529a auth_key_id:long date:int device:string location:string = Update;
```

[`updateNewAuthorization`](../../constructor/updateNewAuthorization/README.md)

## Types `+6 -1`

### Added 6

[`InputPhoneCall`](../../type/InputPhoneCall/README.md) , [`phone.PhoneCall`](../../type/phone.PhoneCall/README.md) , [`PhoneCall`](../../type/PhoneCall/README.md) , [`PhoneCallDiscardReason`](../../type/PhoneCallDiscardReason/README.md) , [`PhoneCallProtocol`](../../type/PhoneCallProtocol/README.md) , [`PhoneConnection`](../../type/PhoneConnection/README.md)

### Removed 1

`EmbedPostMedia`
