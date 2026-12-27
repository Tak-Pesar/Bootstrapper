[Overview](../../README.md) / [Layers](../../layers.md) / Layer 91

# Layer 91

Compared with layer 90

* Date : 2018-12-21
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/6d9f40db30c8fb01313fd332960df54a236e681a/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 90](../../layer/90/README.md)
* Next : [Layer 92](../../layer/92/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/91/](https://tl.liveproto.dev/layer/91/)

## Methods `+5 ~3 -1`

### Added 5

```diff
+ contacts.deleteByPhones#1013fd9e phones:Vector<string> = Bool;
+ messages.getOnlines#6e2be050 peer:InputPeer = ChatOnlines;
+ messages.getPollResults#73bb643b peer:InputPeer msg_id:int = Updates;
+ messages.getStatsURL#83f6c0cd peer:InputPeer = StatsURL;
+ messages.sendVote#10ea6184 peer:InputPeer msg_id:int options:Vector<bytes> = Updates;
```

[`contacts.deleteByPhones`](../../method/contacts.deleteByPhones/README.md) , [`messages.getOnlines`](../../method/messages.getOnlines/README.md) , [`messages.getPollResults`](../../method/messages.getPollResults/README.md) , [`messages.sendVote`](../../method/messages.sendVote/README.md)

### Changed 3

```diff
- messages.editInlineBotMessage#adc3e828 flags:# no_webpage:flags.1?true stop_geo_live:flags.12?true id:InputBotInlineMessageID message:flags.11?string media:flags.14?InputMedia reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> geo_point:flags.13?InputGeoPoint = Bool;
+ messages.editInlineBotMessage#83557dba flags:# no_webpage:flags.1?true id:InputBotInlineMessageID message:flags.11?string media:flags.14?InputMedia reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> = Bool;
- messages.editMessage#c000e4c8 flags:# no_webpage:flags.1?true stop_geo_live:flags.12?true peer:InputPeer id:int message:flags.11?string media:flags.14?InputMedia reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> geo_point:flags.13?InputGeoPoint = Updates;
+ messages.editMessage#d116f31e flags:# no_webpage:flags.1?true peer:InputPeer id:int message:flags.11?string media:flags.14?InputMedia reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> = Updates;
- messages.sendInlineBotResult#b16e06fe flags:# silent:flags.5?true background:flags.6?true clear_draft:flags.7?true peer:InputPeer reply_to_msg_id:flags.0?int random_id:long query_id:long id:string = Updates;
+ messages.sendInlineBotResult#b16e06fe flags:# silent:flags.5?true background:flags.6?true clear_draft:flags.7?true hide_via:flags.11?true peer:InputPeer reply_to_msg_id:flags.0?int random_id:long query_id:long id:string = Updates;
```

[`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.sendInlineBotResult`](../../method/messages.sendInlineBotResult/README.md)

### Removed 1

```diff
- channels.updatePinnedMessage#a72ded52 flags:# silent:flags.0?true channel:InputChannel id:int = Updates;
```

## Constructors `+9 ~5`

### Added 9

```diff
+ chatOnlines#f041e250 onlines:int = ChatOnlines;
+ inputMediaPoll#6b3765b poll:Poll = InputMedia;
+ messageMediaPoll#4bd6e798 poll:Poll results:PollResults = MessageMedia;
+ poll#d5529d06 id:long flags:# closed:flags.0?true question:string answers:Vector<PollAnswer> = Poll;
+ pollAnswer#6ca9c2e9 text:string option:bytes = PollAnswer;
+ pollAnswerVoters#3b6ddad2 flags:# chosen:flags.0?true option:bytes voters:int = PollAnswerVoters;
+ pollResults#5755785a flags:# min:flags.0?true results:flags.1?Vector<PollAnswerVoters> total_voters:flags.2?int = PollResults;
+ statsURL#47a971e0 url:string = StatsURL;
+ updateMessagePoll#aca1657b flags:# poll_id:long poll:flags.0?Poll results:PollResults = Update;
```

[`chatOnlines`](../../constructor/chatOnlines/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`messageMediaPoll`](../../constructor/messageMediaPoll/README.md) , [`poll`](../../constructor/poll/README.md) , [`pollAnswer`](../../constructor/pollAnswer/README.md) , [`pollAnswerVoters`](../../constructor/pollAnswerVoters/README.md) , [`pollResults`](../../constructor/pollResults/README.md) , [`statsURL`](../../constructor/statsURL/README.md) , [`updateMessagePoll`](../../constructor/updateMessagePoll/README.md)

### Changed 5

```diff
- channelFull#76af5481 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true id:int about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?int migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int = ChatFull;
+ channelFull#1c87a71a flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_view_stats:flags.12?true id:int about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?int migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int = ChatFull;
- config#e6ca25f6 flags:# phonecalls_enabled:flags.1?true default_p2p_contacts:flags.3?true preload_featured_stickers:flags.4?true ignore_phone_entities:flags.5?true revoke_pm_inbox:flags.6?true blocked_mode:flags.8?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> dc_txt_domain_name:string chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int revoke_time_limit:int revoke_pm_time_limit:int rating_e_decay:int stickers_recent_limit:int stickers_faved_limit:int channels_read_media_period:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string autoupdate_url_prefix:flags.7?string gif_search_username:flags.9?string venue_search_username:flags.10?string img_search_username:flags.11?string static_maps_provider:flags.12?string caption_length_max:int message_length_max:int webfile_dc_id:int suggested_lang_code:flags.2?string lang_pack_version:flags.2?int base_lang_pack_version:flags.2?int = Config;
+ config#e6ca25f6 flags:# phonecalls_enabled:flags.1?true default_p2p_contacts:flags.3?true preload_featured_stickers:flags.4?true ignore_phone_entities:flags.5?true revoke_pm_inbox:flags.6?true blocked_mode:flags.8?true pfs_enabled:flags.13?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> dc_txt_domain_name:string chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int revoke_time_limit:int revoke_pm_time_limit:int rating_e_decay:int stickers_recent_limit:int stickers_faved_limit:int channels_read_media_period:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string autoupdate_url_prefix:flags.7?string gif_search_username:flags.9?string venue_search_username:flags.10?string img_search_username:flags.11?string static_maps_provider:flags.12?string caption_length_max:int message_length_max:int webfile_dc_id:int suggested_lang_code:flags.2?string lang_pack_version:flags.2?int base_lang_pack_version:flags.2?int = Config;
- inputMediaGeoLive#7b1a118f geo_point:InputGeoPoint period:int = InputMedia;
+ inputMediaGeoLive#ce4e82fd flags:# stopped:flags.0?true geo_point:InputGeoPoint period:flags.1?int = InputMedia;
- messageActionContactSignUp#70ef8294 flags:# silent:flags.0?true = MessageAction;
+ messageActionContactSignUp#f3f25f76 = MessageAction;
- messages.channelMessages#99262e37 flags:# pts:int count:int messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Messages;
+ messages.channelMessages#99262e37 flags:# inexact:flags.1?true pts:int count:int messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Messages;
```

[`channelFull`](../../constructor/channelFull/README.md) , [`config`](../../constructor/config/README.md) , [`inputMediaGeoLive`](../../constructor/inputMediaGeoLive/README.md) , [`messageActionContactSignUp`](../../constructor/messageActionContactSignUp/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md)

## Types `+6`

### Added 6

[`ChatOnlines`](../../type/ChatOnlines/README.md) , [`Poll`](../../type/Poll/README.md) , [`PollAnswer`](../../type/PollAnswer/README.md) , [`PollAnswerVoters`](../../type/PollAnswerVoters/README.md) , [`PollResults`](../../type/PollResults/README.md) , [`StatsURL`](../../type/StatsURL/README.md)
