[Overview](../../README.md) / [Layers](../../layers.md) / Layer 75

# Layer 75

Compared with layer 74

* Date : 2018-02-08
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/31234cb487adc363b008aa83085cbed9e29b7c50/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 74](../../layer/74/README.md)
* Next : [Layer 76](../../layer/76/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/75/](https://tl.liveproto.dev/layer/75/)

## Methods `+6 ~4`

### Added 6

```diff
+ channels.changeFeedBroadcast#2528871e flags:# channel:InputChannel feed_id:flags.0?int = Bool;
+ channels.getFeed#18117df2 flags:# offset_to_max_read:flags.3?true feed_id:int offset_position:flags.0?FeedPosition add_offset:int limit:int max_position:flags.1?FeedPosition min_position:flags.2?FeedPosition sources_hash:int hash:int = messages.FeedMessages;
+ channels.getFeedSources#d8ce236e flags:# feed_id:flags.0?int hash:int = channels.FeedSources;
+ channels.readFeed#9c3011d feed_id:int max_position:FeedPosition = Updates;
+ channels.searchFeed#88325369 feed_id:int q:string offset_date:int offset_peer:InputPeer offset_id:int limit:int = messages.Messages;
+ channels.setFeedBroadcasts#7e91b8f2 feed_id:int channels:Vector<InputChannel> also_newly_joined:Bool = Bool;
```

### Changed 4

```diff
- messages.getDialogs#191ba9c5 flags:# exclude_pinned:flags.0?true offset_date:int offset_id:int offset_peer:InputPeer limit:int = messages.Dialogs;
+ messages.getDialogs#5c0fae2 flags:# exclude_pinned:flags.0?true feed_id:flags.1?int offset_date:int offset_id:int offset_peer:InputPeer limit:int = messages.Dialogs;
- messages.getPeerDialogs#2d9776b9 peers:Vector<InputPeer> = messages.PeerDialogs;
+ messages.getPeerDialogs#e470bcfd peers:Vector<InputDialogPeer> = messages.PeerDialogs;
- messages.reorderPinnedDialogs#959ff644 flags:# force:flags.0?true order:Vector<InputPeer> = Bool;
+ messages.reorderPinnedDialogs#5b51d63f flags:# force:flags.0?true order:Vector<InputDialogPeer> = Bool;
- messages.toggleDialogPin#3289be6a flags:# pinned:flags.0?true peer:InputPeer = Bool;
+ messages.toggleDialogPin#a731e257 flags:# pinned:flags.0?true peer:InputDialogPeer = Bool;
```

[`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md) , [`messages.reorderPinnedDialogs`](../../method/messages.reorderPinnedDialogs/README.md) , [`messages.toggleDialogPin`](../../method/messages.toggleDialogPin/README.md)

## Constructors `+13 ~3`

### Added 13

```diff
+ channels.feedSources#8e8bca3d flags:# newly_joined_feed:flags.0?int feeds:Vector<FeedBroadcasts> chats:Vector<Chat> users:Vector<User> = channels.FeedSources;
+ channels.feedSourcesNotModified#88b12a17 = channels.FeedSources;
+ dialogFeed#36086d42 flags:# pinned:flags.2?true peer:Peer top_message:int feed_id:int feed_other_channels:Vector<int> read_max_position:flags.3?FeedPosition unread_count:int unread_muted_count:int = Dialog;
+ dialogPeer#e56dbf05 peer:Peer = DialogPeer;
+ dialogPeerFeed#da429411 feed_id:int = DialogPeer;
+ feedBroadcasts#4f4feaf1 feed_id:int channels:Vector<int> = FeedBroadcasts;
+ feedBroadcastsUngrouped#9a687cba channels:Vector<int> = FeedBroadcasts;
+ feedPosition#5059dc73 date:int peer:Peer id:int = FeedPosition;
+ inputDialogPeer#fcaafeb7 peer:InputPeer = InputDialogPeer;
+ inputDialogPeerFeed#2c38b8cf feed_id:int = InputDialogPeer;
+ messages.feedMessages#55c3a1b1 flags:# max_position:flags.0?FeedPosition min_position:flags.1?FeedPosition read_max_position:flags.2?FeedPosition messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.FeedMessages;
+ messages.feedMessagesNotModified#4678d0cf = messages.FeedMessages;
+ updateReadFeed#994852a9 feed_id:int max_position:FeedPosition = Update;
```

[`dialogPeer`](../../constructor/dialogPeer/README.md) , [`inputDialogPeer`](../../constructor/inputDialogPeer/README.md)

### Changed 3

```diff
- channel#450b7115 flags:# creator:flags.0?true left:flags.2?true editor:flags.3?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true democracy:flags.10?true signatures:flags.11?true min:flags.12?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string admin_rights:flags.14?ChannelAdminRights banned_rights:flags.15?ChannelBannedRights participants_count:flags.17?int = Chat;
+ channel#c88974ac flags:# creator:flags.0?true left:flags.2?true editor:flags.3?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true democracy:flags.10?true signatures:flags.11?true min:flags.12?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string admin_rights:flags.14?ChannelAdminRights banned_rights:flags.15?ChannelBannedRights participants_count:flags.17?int feed_id:flags.18?int = Chat;
- updateDialogPinned#d711a2cc flags:# pinned:flags.0?true peer:Peer = Update;
+ updateDialogPinned#19d27f3c flags:# pinned:flags.0?true peer:DialogPeer = Update;
- updatePinnedDialogs#d8caf68d flags:# order:flags.0?Vector<Peer> = Update;
+ updatePinnedDialogs#ea4cb65b flags:# order:flags.0?Vector<DialogPeer> = Update;
```

[`channel`](../../constructor/channel/README.md) , [`updateDialogPinned`](../../constructor/updateDialogPinned/README.md) , [`updatePinnedDialogs`](../../constructor/updatePinnedDialogs/README.md)

## Types `+6`

### Added 6

`channels.FeedSources` , `FeedBroadcasts` , `FeedPosition` , `messages.FeedMessages`

[`DialogPeer`](../../type/DialogPeer/README.md) , [`InputDialogPeer`](../../type/InputDialogPeer/README.md)
