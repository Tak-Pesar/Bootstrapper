[Overview](../../README.md) / [Layers](../../layers.md) / Layer 61

# Layer 61

Compared with layer 60

* Date : 2016-12-30
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/85b434bee4758ada2c9ba095faaba82bf06036db/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 60](../../layer/60/README.md)
* Next : [Layer 62](../../layer/62/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/61/](https://tl.liveproto.dev/layer/61/)

Layer 60 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Methods `+3 ~1`

### Added 3

```diff
+ messages.getPinnedDialogs#e254d64e = messages.PeerDialogs;
+ messages.reorderPinnedDialogs#959ff644 flags:# force:flags.0?true order:Vector<InputPeer> = Bool;
+ messages.toggleDialogPin#3289be6a flags:# pinned:flags.0?true peer:InputPeer = Bool;
```

[`messages.getPinnedDialogs`](../../method/messages.getPinnedDialogs/README.md) , [`messages.reorderPinnedDialogs`](../../method/messages.reorderPinnedDialogs/README.md) , [`messages.toggleDialogPin`](../../method/messages.toggleDialogPin/README.md)

### Changed 1

```diff
- messages.getDialogs#6b47f94d offset_date:int offset_id:int offset_peer:InputPeer limit:int = messages.Dialogs;
+ messages.getDialogs#191ba9c5 flags:# exclude_pinned:flags.0?true offset_date:int offset_id:int offset_peer:InputPeer limit:int = messages.Dialogs;
```

[`messages.getDialogs`](../../method/messages.getDialogs/README.md)

## Constructors `+6 ~4`

### Added 6

```diff
+ phoneCallDiscardReasonBusy#faf7e8c9 = PhoneCallDiscardReason;
+ phoneCallDiscardReasonDisconnect#e095c1a0 = PhoneCallDiscardReason;
+ phoneCallDiscardReasonHangup#57adc690 = PhoneCallDiscardReason;
+ phoneCallDiscardReasonMissed#85e42301 = PhoneCallDiscardReason;
+ updateDialogPinned#d711a2cc flags:# pinned:flags.0?true peer:Peer = Update;
+ updatePinnedDialogs#d8caf68d flags:# order:flags.0?Vector<Peer> = Update;
```

[`phoneCallDiscardReasonBusy`](../../constructor/phoneCallDiscardReasonBusy/README.md) , [`phoneCallDiscardReasonDisconnect`](../../constructor/phoneCallDiscardReasonDisconnect/README.md) , [`phoneCallDiscardReasonHangup`](../../constructor/phoneCallDiscardReasonHangup/README.md) , [`phoneCallDiscardReasonMissed`](../../constructor/phoneCallDiscardReasonMissed/README.md) , [`updateDialogPinned`](../../constructor/updateDialogPinned/README.md) , [`updatePinnedDialogs`](../../constructor/updatePinnedDialogs/README.md)

### Changed 4

```diff
- config#b6735d71 flags:# phonecalls_enabled:flags.1?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int rating_e_decay:int stickers_recent_limit:int tmp_sessions:flags.0?int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int disabled_features:Vector<DisabledFeature> = Config;
+ config#3af6fb5f flags:# phonecalls_enabled:flags.1?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int rating_e_decay:int stickers_recent_limit:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int disabled_features:Vector<DisabledFeature> = Config;
- dialog#66ffba14 flags:# peer:Peer top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int notify_settings:PeerNotifySettings pts:flags.0?int draft:flags.1?DraftMessage = Dialog;
+ dialog#66ffba14 flags:# pinned:flags.2?true peer:Peer top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int notify_settings:PeerNotifySettings pts:flags.0?int draft:flags.1?DraftMessage = Dialog;
- pageBlockAuthorDate#3d5b64f2 author:string published_date:int = PageBlock;
+ pageBlockAuthorDate#baafe5e0 author:RichText published_date:int = PageBlock;
- pageBlockEmbed#d935d8fb flags:# full_width:flags.0?true allow_scrolling:flags.3?true url:flags.1?string html:flags.2?string w:int h:int caption:RichText = PageBlock;
+ pageBlockEmbed#cde200d1 flags:# full_width:flags.0?true allow_scrolling:flags.3?true url:flags.1?string html:flags.2?string poster_photo_id:flags.4?long w:int h:int caption:RichText = PageBlock;
```

[`config`](../../constructor/config/README.md) , [`dialog`](../../constructor/dialog/README.md) , [`pageBlockAuthorDate`](../../constructor/pageBlockAuthorDate/README.md) , [`pageBlockEmbed`](../../constructor/pageBlockEmbed/README.md)

## Types `+1`

### Added 1

[`PhoneCallDiscardReason`](../../type/PhoneCallDiscardReason/README.md)
