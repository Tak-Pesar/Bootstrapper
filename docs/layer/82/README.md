[Overview](../../README.md) / [Layers](../../layers.md) / Layer 82

# Layer 82

Compared with layer 81

* Date : 2018-06-27
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/ff53404d5bd1926d0ceca7f74c5aa47604d939aa/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 81](../../layer/81/README.md)
* Next : [Layer 83](../../layer/83/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/82/](https://tl.liveproto.dev/layer/82/)

## Methods `+3 ~1`

### Added 3

```diff
+ contacts.toggleTopPeers#8514bdda enabled:Bool = Bool;
+ messages.getDialogUnreadMarks#22e24e22 = Vector<DialogPeer>;
+ messages.markDialogUnread#c286d98f flags:# unread:flags.0?true peer:InputDialogPeer = Bool;
```

[`contacts.toggleTopPeers`](../../method/contacts.toggleTopPeers/README.md) , [`messages.getDialogUnreadMarks`](../../method/messages.getDialogUnreadMarks/README.md) , [`messages.markDialogUnread`](../../method/messages.markDialogUnread/README.md)

### Changed 1

```diff
- messages.getDialogs#191ba9c5 flags:# exclude_pinned:flags.0?true offset_date:int offset_id:int offset_peer:InputPeer limit:int = messages.Dialogs;
+ messages.getDialogs#b098aee6 flags:# exclude_pinned:flags.0?true offset_date:int offset_id:int offset_peer:InputPeer limit:int hash:int = messages.Dialogs;
```

[`messages.getDialogs`](../../method/messages.getDialogs/README.md)

## Constructors `+4 ~9`

### Added 4

```diff
+ contacts.topPeersDisabled#b52c939d = contacts.TopPeers;
+ inputWebFileGeoPointLocation#9f2221c9 geo_point:InputGeoPoint access_hash:long w:int h:int zoom:int scale:int = InputWebFileLocation;
+ messages.dialogsNotModified#f0e3e596 count:int = messages.Dialogs;
+ updateDialogUnreadMark#e16459c3 flags:# unread:flags.0?true peer:DialogPeer = Update;
```

[`contacts.topPeersDisabled`](../../constructor/contacts.topPeersDisabled/README.md) , [`inputWebFileGeoPointLocation`](../../constructor/inputWebFileGeoPointLocation/README.md) , [`messages.dialogsNotModified`](../../constructor/messages.dialogsNotModified/README.md) , [`updateDialogUnreadMark`](../../constructor/updateDialogUnreadMark/README.md)

### Changed 9

```diff
- botInlineMessageMediaContact#35edb4d4 flags:# phone_number:string first_name:string last_name:string reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
+ botInlineMessageMediaContact#18d1cdc2 flags:# phone_number:string first_name:string last_name:string vcard:string reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
- config#eb7bb160 flags:# phonecalls_enabled:flags.1?true default_p2p_contacts:flags.3?true preload_featured_stickers:flags.4?true ignore_phone_entities:flags.5?true revoke_pm_inbox:flags.6?true blocked_mode:flags.8?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int revoke_time_limit:int revoke_pm_time_limit:int rating_e_decay:int stickers_recent_limit:int stickers_faved_limit:int channels_read_media_period:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string autoupdate_url_prefix:flags.7?string suggested_lang_code:flags.2?string lang_pack_version:flags.2?int = Config;
+ config#3213dbba flags:# phonecalls_enabled:flags.1?true default_p2p_contacts:flags.3?true preload_featured_stickers:flags.4?true ignore_phone_entities:flags.5?true revoke_pm_inbox:flags.6?true blocked_mode:flags.8?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> dc_txt_domain_name:string chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int revoke_time_limit:int revoke_pm_time_limit:int rating_e_decay:int stickers_recent_limit:int stickers_faved_limit:int channels_read_media_period:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string autoupdate_url_prefix:flags.7?string gif_search_username:flags.9?string venue_search_username:flags.10?string img_search_username:flags.11?string static_maps_provider:flags.12?string caption_length_max:int message_length_max:int webfile_dc_id:int suggested_lang_code:flags.2?string lang_pack_version:flags.2?int = Config;
- dialog#e4def5db flags:# pinned:flags.2?true peer:Peer top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int unread_mentions_count:int notify_settings:PeerNotifySettings pts:flags.0?int draft:flags.1?DraftMessage = Dialog;
+ dialog#e4def5db flags:# pinned:flags.2?true unread_mark:flags.3?true peer:Peer top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int unread_mentions_count:int notify_settings:PeerNotifySettings pts:flags.0?int draft:flags.1?DraftMessage = Dialog;
- draftMessageEmpty#ba4baec5 = DraftMessage;
+ draftMessageEmpty#1b0c841a flags:# date:flags.0?int = DraftMessage;
- geoPoint#2049d70c long:double lat:double = GeoPoint;
+ geoPoint#296f104 long:double lat:double access_hash:long = GeoPoint;
- inputBotInlineMessageMediaContact#2daf01a7 flags:# phone_number:string first_name:string last_name:string reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
+ inputBotInlineMessageMediaContact#a6edbffd flags:# phone_number:string first_name:string last_name:string vcard:string reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
- inputMediaContact#a6e45987 phone_number:string first_name:string last_name:string = InputMedia;
+ inputMediaContact#f8ab7dfb phone_number:string first_name:string last_name:string vcard:string = InputMedia;
- messageMediaContact#5e7d2f39 phone_number:string first_name:string last_name:string user_id:int = MessageMedia;
+ messageMediaContact#cbf24940 phone_number:string first_name:string last_name:string vcard:string user_id:int = MessageMedia;
- webDocument#c61acbd8 url:string access_hash:long size:int mime_type:string attributes:Vector<DocumentAttribute> dc_id:int = WebDocument;
+ webDocument#1c570ed1 url:string access_hash:long size:int mime_type:string attributes:Vector<DocumentAttribute> = WebDocument;
```

[`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`config`](../../constructor/config/README.md) , [`dialog`](../../constructor/dialog/README.md) , [`draftMessageEmpty`](../../constructor/draftMessageEmpty/README.md) , [`geoPoint`](../../constructor/geoPoint/README.md) , [`inputBotInlineMessageMediaContact`](../../constructor/inputBotInlineMessageMediaContact/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`webDocument`](../../constructor/webDocument/README.md)
