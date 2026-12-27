[Overview](../../README.md) / [Layers](../../layers.md) / Layer 87

# Layer 87

Compared with layer 86

* Date : 2018-11-16
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/228fb2f80d7218c081cb95fdd839dbfac0253506/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 86](../../layer/86/README.md)
* Next : [Layer 88](../../layer/88/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/87/](https://tl.liveproto.dev/layer/87/)

## Methods `+3 ~1`

### Added 3

```diff
+ contacts.getContactIDs#2caa4a42 hash:int = Vector<int>;
+ langpack.getLanguage#6a596502 lang_pack:string lang_code:string = LangPackLanguage;
+ messages.updatePinnedMessage#d2aaf7ec flags:# silent:flags.0?true peer:InputPeer id:int = Updates;
```

[`contacts.getContactIDs`](../../method/contacts.getContactIDs/README.md) , [`langpack.getLanguage`](../../method/langpack.getLanguage/README.md) , [`messages.updatePinnedMessage`](../../method/messages.updatePinnedMessage/README.md)

### Changed 1

```diff
- langpack.getDifference#b2e4d7d from_version:int = LangPackDifference;
+ langpack.getDifference#9d51e814 lang_code:string from_version:int = LangPackDifference;
```

[`langpack.getDifference`](../../method/langpack.getDifference/README.md)

## Constructors `+4 ~6`

### Added 4

```diff
+ inputNotifyBroadcasts#b1db7c7e = InputNotifyPeer;
+ notifyBroadcasts#d612e8ef = NotifyPeer;
+ updateChatPinnedMessage#22893b26 chat_id:int id:int = Update;
+ updateUserPinnedMessage#4c43da18 user_id:int id:int = Update;
```

[`inputNotifyBroadcasts`](../../constructor/inputNotifyBroadcasts/README.md) , [`notifyBroadcasts`](../../constructor/notifyBroadcasts/README.md)

### Changed 6

```diff
- chatFull#2e02a614 id:int participants:ChatParticipants chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:Vector<BotInfo> = ChatFull;
+ chatFull#edd2a791 flags:# id:int participants:ChatParticipants chat_photo:flags.2?Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:flags.3?Vector<BotInfo> pinned_msg_id:flags.6?int = ChatFull;
- config#3213dbba flags:# phonecalls_enabled:flags.1?true default_p2p_contacts:flags.3?true preload_featured_stickers:flags.4?true ignore_phone_entities:flags.5?true revoke_pm_inbox:flags.6?true blocked_mode:flags.8?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> dc_txt_domain_name:string chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int revoke_time_limit:int revoke_pm_time_limit:int rating_e_decay:int stickers_recent_limit:int stickers_faved_limit:int channels_read_media_period:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string autoupdate_url_prefix:flags.7?string gif_search_username:flags.9?string venue_search_username:flags.10?string img_search_username:flags.11?string static_maps_provider:flags.12?string caption_length_max:int message_length_max:int webfile_dc_id:int suggested_lang_code:flags.2?string lang_pack_version:flags.2?int = Config;
+ config#e6ca25f6 flags:# phonecalls_enabled:flags.1?true default_p2p_contacts:flags.3?true preload_featured_stickers:flags.4?true ignore_phone_entities:flags.5?true revoke_pm_inbox:flags.6?true blocked_mode:flags.8?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> dc_txt_domain_name:string chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int revoke_time_limit:int revoke_pm_time_limit:int rating_e_decay:int stickers_recent_limit:int stickers_faved_limit:int channels_read_media_period:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string autoupdate_url_prefix:flags.7?string gif_search_username:flags.9?string venue_search_username:flags.10?string img_search_username:flags.11?string static_maps_provider:flags.12?string caption_length_max:int message_length_max:int webfile_dc_id:int suggested_lang_code:flags.2?string lang_pack_version:flags.2?int base_lang_pack_version:flags.2?int = Config;
- langPackLanguage#117698f1 name:string native_name:string lang_code:string = LangPackLanguage;
+ langPackLanguage#651b98d flags:# official:flags.0?true rtl:flags.2?true name:string native_name:string lang_code:string base_lang_code:flags.1?string plural_code:string strings_count:int translated_count:int = LangPackLanguage;
- message#44f9b43d flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true id:int from_id:flags.8?int to_id:Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?int reply_to_msg_id:flags.3?int date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long = Message;
+ message#44f9b43d flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true from_scheduled:flags.18?true id:int from_id:flags.8?int to_id:Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?int reply_to_msg_id:flags.3?int date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long = Message;
- updateLangPackTooLong#10c2404b = Update;
+ updateLangPackTooLong#46560264 lang_code:string = Update;
- userFull#f220f3f flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true user:User about:flags.1?string link:contacts.Link profile_photo:flags.2?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo common_chats_count:int = UserFull;
+ userFull#8ea4a881 flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true user:User about:flags.1?string link:contacts.Link profile_photo:flags.2?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int = UserFull;
```

[`chatFull`](../../constructor/chatFull/README.md) , [`config`](../../constructor/config/README.md) , [`langPackLanguage`](../../constructor/langPackLanguage/README.md) , [`message`](../../constructor/message/README.md) , [`updateLangPackTooLong`](../../constructor/updateLangPackTooLong/README.md) , [`userFull`](../../constructor/userFull/README.md)
