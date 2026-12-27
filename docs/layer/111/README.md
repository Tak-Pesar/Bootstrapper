[Overview](../../README.md) / [Layers](../../layers.md) / Layer 111

# Layer 111

Compared with layer 110

* Date : 2020-03-27
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/ed715fb8100f84ac328e9e022a43869a47da8b8e/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 110](../../layer/110/README.md)
* Next : [Layer 112](../../layer/112/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/111/](https://tl.liveproto.dev/layer/111/)

## Methods `+7 -1`

### Added 7

```diff
+ messages.getDialogFilters#f19ed96d = Vector<DialogFilter>;
+ messages.getSuggestedDialogFilters#a29cd42c = Vector<DialogFilterSuggested>;
+ messages.updateDialogFilter#1ad4a04a flags:# id:int filter:flags.0?DialogFilter = Bool;
+ messages.updateDialogFiltersOrder#c563c1e4 order:Vector<int> = Bool;
+ req_pq#60469778 nonce:int128 = ResPQ;
+ stats.getBroadcastStats#ab42441a flags:# dark:flags.0?true channel:InputChannel = stats.BroadcastStats;
+ stats.loadAsyncGraph#621d5fa0 flags:# token:string x:flags.0?long = StatsGraph;
```

[`messages.getDialogFilters`](../../method/messages.getDialogFilters/README.md) , [`messages.getSuggestedDialogFilters`](../../method/messages.getSuggestedDialogFilters/README.md) , [`messages.updateDialogFilter`](../../method/messages.updateDialogFilter/README.md) , [`messages.updateDialogFiltersOrder`](../../method/messages.updateDialogFiltersOrder/README.md) , [`req_pq`](../../method/req_pq/README.md) , [`stats.getBroadcastStats`](../../method/stats.getBroadcastStats/README.md) , [`stats.loadAsyncGraph`](../../method/stats.loadAsyncGraph/README.md)

### Removed 1

```diff
- http_wait#9299359f max_delay:int wait_after:int max_wait:int = HttpWait;
```

## Constructors `+20 ~4 -1`

### Added 20

```diff
+ dialogFilter#7438f7e8 flags:# contacts:flags.0?true non_contacts:flags.1?true groups:flags.2?true broadcasts:flags.3?true bots:flags.4?true exclude_muted:flags.11?true exclude_read:flags.12?true exclude_archived:flags.13?true id:int title:string emoticon:flags.25?string pinned_peers:Vector<InputPeer> include_peers:Vector<InputPeer> exclude_peers:Vector<InputPeer> = DialogFilter;
+ dialogFilterSuggested#77744d4a filter:DialogFilter description:string = DialogFilterSuggested;
+ http_wait#9299359f max_delay:int wait_after:int max_wait:int = HttpWait;
+ inputMediaDice#aeffa807 = InputMedia;
+ inputStickerSetDice#79e21a53 = InputStickerSet;
+ messageInteractionCounters#ad4fc9bd msg_id:int views:int forwards:int = MessageInteractionCounters;
+ messageMediaDice#638fe46b value:int = MessageMedia;
+ null#56730bcc = Null;
+ p_q_inner_data#83c95aec pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 = P_Q_inner_data;
+ p_q_inner_data_temp#3c6a84d4 pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 expires_in:int = P_Q_inner_data;
+ stats.broadcastStats#bdf78394 period:StatsDateRangeDays followers:StatsAbsValueAndPrev views_per_post:StatsAbsValueAndPrev shares_per_post:StatsAbsValueAndPrev enabled_notifications:StatsPercentValue growth_graph:StatsGraph followers_graph:StatsGraph mute_graph:StatsGraph top_hours_graph:StatsGraph interactions_graph:StatsGraph iv_interactions_graph:StatsGraph views_by_source_graph:StatsGraph new_followers_by_source_graph:StatsGraph languages_graph:StatsGraph recent_message_interactions:Vector<MessageInteractionCounters> = stats.BroadcastStats;
+ statsAbsValueAndPrev#cb43acde current:double previous:double = StatsAbsValueAndPrev;
+ statsDateRangeDays#b637edaf min_date:int max_date:int = StatsDateRangeDays;
+ statsGraph#8ea464b6 flags:# json:DataJSON zoom_token:flags.0?string = StatsGraph;
+ statsGraphAsync#4a27eb2d token:string = StatsGraph;
+ statsGraphError#bedc9822 error:string = StatsGraph;
+ statsPercentValue#cbce2fe0 part:double total:double = StatsPercentValue;
+ updateDialogFilter#26ffde7d flags:# id:int filter:flags.0?DialogFilter = Update;
+ updateDialogFilterOrder#a5d72105 order:Vector<int> = Update;
+ updateDialogFilters#3504914f = Update;
```

[`dialogFilter`](../../constructor/dialogFilter/README.md) , [`dialogFilterSuggested`](../../constructor/dialogFilterSuggested/README.md) , [`http_wait`](../../constructor/http_wait/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputStickerSetDice`](../../constructor/inputStickerSetDice/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`null`](../../constructor/null/README.md) , [`p_q_inner_data`](../../constructor/p_q_inner_data/README.md) , [`p_q_inner_data_temp`](../../constructor/p_q_inner_data_temp/README.md) , [`stats.broadcastStats`](../../constructor/stats.broadcastStats/README.md) , [`statsAbsValueAndPrev`](../../constructor/statsAbsValueAndPrev/README.md) , [`statsDateRangeDays`](../../constructor/statsDateRangeDays/README.md) , [`statsGraph`](../../constructor/statsGraph/README.md) , [`statsGraphAsync`](../../constructor/statsGraphAsync/README.md) , [`statsGraphError`](../../constructor/statsGraphError/README.md) , [`statsPercentValue`](../../constructor/statsPercentValue/README.md) , [`updateDialogFilter`](../../constructor/updateDialogFilter/README.md) , [`updateDialogFilterOrder`](../../constructor/updateDialogFilterOrder/README.md) , [`updateDialogFilters`](../../constructor/updateDialogFilters/README.md)

### Changed 4

```diff
- channelFull#2d895c74 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_view_stats:flags.12?true can_set_location:flags.16?true has_scheduled:flags.19?true id:int about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?int migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?int location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int pts:int = ChatFull;
+ channelFull#f0e6672a flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_view_stats:flags.12?true can_set_location:flags.16?true has_scheduled:flags.19?true id:int about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?int migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.14?int location:flags.15?ChannelLocation slowmode_seconds:flags.17?int slowmode_next_send_date:flags.18?int stats_dc:flags.12?int pts:int = ChatFull;
- page#ae891bec flags:# part:flags.0?true rtl:flags.1?true v2:flags.2?true url:string blocks:Vector<PageBlock> photos:Vector<Photo> documents:Vector<Document> = Page;
+ page#98657f0d flags:# part:flags.0?true rtl:flags.1?true v2:flags.2?true url:string blocks:Vector<PageBlock> photos:Vector<Photo> documents:Vector<Document> views:flags.3?int = Page;
- phoneCallProtocol#a2bb35cb flags:# udp_p2p:flags.0?true udp_reflector:flags.1?true min_layer:int max_layer:int = PhoneCallProtocol;
+ phoneCallProtocol#fc878fc8 flags:# udp_p2p:flags.0?true udp_reflector:flags.1?true min_layer:int max_layer:int library_versions:Vector<string> = PhoneCallProtocol;
- webPageNotModified#85849473 = WebPage;
+ webPageNotModified#7311ca11 flags:# cached_page_views:flags.0?int = WebPage;
```

[`channelFull`](../../constructor/channelFull/README.md) , [`page`](../../constructor/page/README.md) , [`phoneCallProtocol`](../../constructor/phoneCallProtocol/README.md) , [`webPageNotModified`](../../constructor/webPageNotModified/README.md)

### Removed 1

```diff
- gzip_packed#3072cfa1 packed_data:string = GzipPacked;
```

## Types `+10 -1`

### Added 10

`MessageInteractionCounters`

[`DialogFilter`](../../type/DialogFilter/README.md) , [`DialogFilterSuggested`](../../type/DialogFilterSuggested/README.md) , [`HttpWait`](../../type/HttpWait/README.md) , [`Null`](../../type/Null/README.md) , [`stats.BroadcastStats`](../../type/stats.BroadcastStats/README.md) , [`StatsAbsValueAndPrev`](../../type/StatsAbsValueAndPrev/README.md) , [`StatsDateRangeDays`](../../type/StatsDateRangeDays/README.md) , [`StatsGraph`](../../type/StatsGraph/README.md) , [`StatsPercentValue`](../../type/StatsPercentValue/README.md)

### Removed 1

`GzipPacked`
