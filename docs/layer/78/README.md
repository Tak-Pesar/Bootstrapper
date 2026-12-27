[Overview](../../README.md) / [Layers](../../layers.md) / Layer 78

# Layer 78

Compared with layer 77

* Date : 2018-05-18
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/4478c0a1432929340649c3ec5f8434836fe3e2bd/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 77](../../layer/77/README.md)
* Next : [Layer 79](../../layer/79/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/78/](https://tl.liveproto.dev/layer/78/)

## Methods `+2 ~2 -6`

### Added 2

```diff
+ help.getProxyData#3d7758e1 = help.ProxyData;
+ req_pq_multi#be7e8ef1 nonce:int128 = ResPQ;
```

[`req_pq_multi`](../../method/req_pq_multi/README.md)

### Changed 2

```diff
- initConnection#c7481da6 {X:Type} api_id:int device_model:string system_version:string app_version:string system_lang_code:string lang_pack:string lang_code:string query:!X = X;
+ initConnection#785188b8 {X:Type} flags:# api_id:int device_model:string system_version:string app_version:string system_lang_code:string lang_pack:string lang_code:string proxy:flags.0?InputClientProxy query:!X = X;
- messages.getDialogs#5c0fae2 flags:# exclude_pinned:flags.0?true feed_id:flags.1?int offset_date:int offset_id:int offset_peer:InputPeer limit:int = messages.Dialogs;
+ messages.getDialogs#191ba9c5 flags:# exclude_pinned:flags.0?true offset_date:int offset_id:int offset_peer:InputPeer limit:int = messages.Dialogs;
```

[`initConnection`](../../method/initConnection/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md)

### Removed 6

```diff
- channels.changeFeedBroadcast#ffb37511 flags:# channel:InputChannel feed_id:flags.0?int = Updates;
- channels.getFeed#b90f450 flags:# offset_to_max_read:flags.3?true feed_id:int offset_position:flags.0?FeedPosition add_offset:int limit:int max_position:flags.1?FeedPosition min_position:flags.2?FeedPosition hash:int = messages.FeedMessages;
- channels.getFeedSources#d8ce236e flags:# feed_id:flags.0?int hash:int = channels.FeedSources;
- channels.readFeed#9c3011d feed_id:int max_position:FeedPosition = Updates;
- channels.searchFeed#88325369 feed_id:int q:string offset_date:int offset_peer:InputPeer offset_id:int limit:int = messages.Messages;
- channels.setFeedBroadcasts#ea80bfae flags:# feed_id:int channels:flags.0?Vector<InputChannel> also_newly_joined:flags.1?Bool = Updates;
```

## Constructors `+9 ~4 -12`

### Added 9

```diff
+ accessPointRule#4679b65f phone_prefix_rules:string dc_id:int ips:vector<IpPort> = AccessPointRule;
+ help.proxyDataEmpty#e09e1fb8 expires:int = help.ProxyData;
+ help.proxyDataPromo#2bf7ee23 expires:int peer:Peer chats:Vector<Chat> users:Vector<User> = help.ProxyData;
+ inputClientProxy#75588b3f address:string port:int = InputClientProxy;
+ ipPort#d433ad73 ipv4:int port:int = IpPort;
+ ipPortSecret#37982646 ipv4:int port:int secret:bytes = IpPort;
+ p_q_inner_data_dc#a9f55f95 pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 dc:int = P_Q_inner_data;
+ p_q_inner_data_temp#3c6a84d4 pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 expires_in:int = P_Q_inner_data;
+ p_q_inner_data_temp_dc#56fddf88 pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 dc:int expires_in:int = P_Q_inner_data;
```

[`accessPointRule`](../../constructor/accessPointRule/README.md) , [`inputClientProxy`](../../constructor/inputClientProxy/README.md) , [`ipPort`](../../constructor/ipPort/README.md) , [`ipPortSecret`](../../constructor/ipPortSecret/README.md) , [`p_q_inner_data_dc`](../../constructor/p_q_inner_data_dc/README.md) , [`p_q_inner_data_temp`](../../constructor/p_q_inner_data_temp/README.md) , [`p_q_inner_data_temp_dc`](../../constructor/p_q_inner_data_temp_dc/README.md)

### Changed 4

```diff
- channel#c88974ac flags:# creator:flags.0?true left:flags.2?true editor:flags.3?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true democracy:flags.10?true signatures:flags.11?true min:flags.12?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string admin_rights:flags.14?ChannelAdminRights banned_rights:flags.15?ChannelBannedRights participants_count:flags.17?int feed_id:flags.18?int = Chat;
+ channel#c88974ac flags:# creator:flags.0?true left:flags.2?true editor:flags.3?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true democracy:flags.10?true signatures:flags.11?true min:flags.12?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string admin_rights:flags.14?ChannelAdminRights banned_rights:flags.15?ChannelBannedRights participants_count:flags.17?int = Chat;
- config#86b5778e flags:# phonecalls_enabled:flags.1?true default_p2p_contacts:flags.3?true preload_featured_stickers:flags.4?true ignore_phone_entities:flags.5?true revoke_pm_inbox:flags.6?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int revoke_time_limit:int revoke_pm_time_limit:int rating_e_decay:int stickers_recent_limit:int stickers_faved_limit:int channels_read_media_period:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string suggested_lang_code:flags.2?string lang_pack_version:flags.2?int = Config;
+ config#eb7bb160 flags:# phonecalls_enabled:flags.1?true default_p2p_contacts:flags.3?true preload_featured_stickers:flags.4?true ignore_phone_entities:flags.5?true revoke_pm_inbox:flags.6?true blocked_mode:flags.8?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int revoke_time_limit:int revoke_pm_time_limit:int rating_e_decay:int stickers_recent_limit:int stickers_faved_limit:int channels_read_media_period:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string autoupdate_url_prefix:flags.7?string suggested_lang_code:flags.2?string lang_pack_version:flags.2?int = Config;
- dcOption#5d8c6cc flags:# ipv6:flags.0?true media_only:flags.1?true tcpo_only:flags.2?true cdn:flags.3?true static:flags.4?true id:int ip_address:string port:int = DcOption;
+ dcOption#18b7a10d flags:# ipv6:flags.0?true media_only:flags.1?true tcpo_only:flags.2?true cdn:flags.3?true static:flags.4?true id:int ip_address:string port:int secret:flags.10?bytes = DcOption;
- help.configSimple#d997c3c5 date:int expires:int dc_id:int ip_port_list:Vector<ipPort> = help.ConfigSimple;
+ help.configSimple#5a592a6c date:int expires:int rules:vector<AccessPointRule> = help.ConfigSimple;
```

[`channel`](../../constructor/channel/README.md) , [`config`](../../constructor/config/README.md) , [`dcOption`](../../constructor/dcOption/README.md) , [`help.configSimple`](../../constructor/help.configSimple/README.md)

### Removed 12

```diff
- channels.feedSources#8e8bca3d flags:# newly_joined_feed:flags.0?int feeds:Vector<FeedBroadcasts> chats:Vector<Chat> users:Vector<User> = channels.FeedSources;
- channels.feedSourcesNotModified#88b12a17 = channels.FeedSources;
- dialogFeed#36086d42 flags:# pinned:flags.2?true peer:Peer top_message:int feed_id:int feed_other_channels:Vector<int> read_max_position:flags.3?FeedPosition unread_count:int unread_muted_count:int = Dialog;
- dialogPeerFeed#da429411 feed_id:int = DialogPeer;
- feedBroadcasts#4f4feaf1 feed_id:int channels:Vector<int> = FeedBroadcasts;
- feedBroadcastsUngrouped#9a687cba channels:Vector<int> = FeedBroadcasts;
- feedPosition#5059dc73 date:int peer:Peer id:int = FeedPosition;
- inputDialogPeerFeed#2c38b8cf feed_id:int = InputDialogPeer;
- messages.feedMessages#55c3a1b1 flags:# max_position:flags.0?FeedPosition min_position:flags.1?FeedPosition read_max_position:flags.2?FeedPosition messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.FeedMessages;
- messages.feedMessagesNotModified#4678d0cf = messages.FeedMessages;
- peerNotifySettingsEmpty#70a68512 = PeerNotifySettings;
- updateReadFeed#6fa68e41 flags:# feed_id:int max_position:FeedPosition unread_count:flags.0?int unread_muted_count:flags.0?int = Update;
```

## Types `+4 -4`

### Added 4

`help.ProxyData`

[`AccessPointRule`](../../type/AccessPointRule/README.md) , [`InputClientProxy`](../../type/InputClientProxy/README.md) , [`IpPort`](../../type/IpPort/README.md)

### Removed 4

`channels.FeedSources` , `FeedBroadcasts` , `FeedPosition` , `messages.FeedMessages`
