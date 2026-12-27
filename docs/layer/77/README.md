[Overview](../../README.md) / [Layers](../../layers.md) / Layer 77

# Layer 77

Compared with layer 76

* Date : 2018-03-06
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/0f901b3728d604ccc55b0d30d3386fcc447151af/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 76](../../layer/76/README.md)
* Next : [Layer 78](../../layer/78/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/77/](https://tl.liveproto.dev/layer/77/)

## Methods `+6 ~1 -1`

### Added 6

```diff
+ channels.changeFeedBroadcast#ffb37511 flags:# channel:InputChannel feed_id:flags.0?int = Updates;
+ channels.getFeed#b90f450 flags:# offset_to_max_read:flags.3?true feed_id:int offset_position:flags.0?FeedPosition add_offset:int limit:int max_position:flags.1?FeedPosition min_position:flags.2?FeedPosition hash:int = messages.FeedMessages;
+ channels.getFeedSources#d8ce236e flags:# feed_id:flags.0?int hash:int = channels.FeedSources;
+ channels.readFeed#9c3011d feed_id:int max_position:FeedPosition = Updates;
+ channels.searchFeed#88325369 feed_id:int q:string offset_date:int offset_peer:InputPeer offset_id:int limit:int = messages.Messages;
+ channels.setFeedBroadcasts#ea80bfae flags:# feed_id:int channels:flags.0?Vector<InputChannel> also_newly_joined:flags.1?Bool = Updates;
```

### Changed 1

```diff
- messages.getDialogs#191ba9c5 flags:# exclude_pinned:flags.0?true offset_date:int offset_id:int offset_peer:InputPeer limit:int = messages.Dialogs;
+ messages.getDialogs#5c0fae2 flags:# exclude_pinned:flags.0?true feed_id:flags.1?int offset_date:int offset_id:int offset_peer:InputPeer limit:int = messages.Dialogs;
```

[`messages.getDialogs`](../../method/messages.getDialogs/README.md)

### Removed 1

```diff
- req_pq_multi#be7e8ef1 nonce:int128 = ResPQ;
```

[`req_pq_multi`](../../method/req_pq_multi/README.md)

## Constructors `+11 ~1`

### Added 11

```diff
+ channels.feedSources#8e8bca3d flags:# newly_joined_feed:flags.0?int feeds:Vector<FeedBroadcasts> chats:Vector<Chat> users:Vector<User> = channels.FeedSources;
+ channels.feedSourcesNotModified#88b12a17 = channels.FeedSources;
+ dialogFeed#36086d42 flags:# pinned:flags.2?true peer:Peer top_message:int feed_id:int feed_other_channels:Vector<int> read_max_position:flags.3?FeedPosition unread_count:int unread_muted_count:int = Dialog;
+ dialogPeerFeed#da429411 feed_id:int = DialogPeer;
+ feedBroadcasts#4f4feaf1 feed_id:int channels:Vector<int> = FeedBroadcasts;
+ feedBroadcastsUngrouped#9a687cba channels:Vector<int> = FeedBroadcasts;
+ feedPosition#5059dc73 date:int peer:Peer id:int = FeedPosition;
+ inputDialogPeerFeed#2c38b8cf feed_id:int = InputDialogPeer;
+ messages.feedMessages#55c3a1b1 flags:# max_position:flags.0?FeedPosition min_position:flags.1?FeedPosition read_max_position:flags.2?FeedPosition messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.FeedMessages;
+ messages.feedMessagesNotModified#4678d0cf = messages.FeedMessages;
+ updateReadFeed#6fa68e41 flags:# feed_id:int max_position:FeedPosition unread_count:flags.0?int unread_muted_count:flags.0?int = Update;
```

### Changed 1

```diff
- channel#450b7115 flags:# creator:flags.0?true left:flags.2?true editor:flags.3?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true democracy:flags.10?true signatures:flags.11?true min:flags.12?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string admin_rights:flags.14?ChannelAdminRights banned_rights:flags.15?ChannelBannedRights participants_count:flags.17?int = Chat;
+ channel#c88974ac flags:# creator:flags.0?true left:flags.2?true editor:flags.3?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true democracy:flags.10?true signatures:flags.11?true min:flags.12?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string admin_rights:flags.14?ChannelAdminRights banned_rights:flags.15?ChannelBannedRights participants_count:flags.17?int feed_id:flags.18?int = Chat;
```

[`channel`](../../constructor/channel/README.md)

## Types `+4`

### Added 4

`channels.FeedSources` , `FeedBroadcasts` , `FeedPosition` , `messages.FeedMessages`
