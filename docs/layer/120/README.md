[Overview](../../README.md) / [Layers](../../layers.md) / Layer 120

# Layer 120

Compared with layer 119

* Date : 2020-10-30
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/cc28ba4284f3d508028b117bea8979ac7cb418c1/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 119](../../layer/119/README.md)
* Next : [Layer 121](../../layer/121/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/120/](https://tl.liveproto.dev/layer/120/)

## Methods `+1 ~2`

### Added 1

```diff
+ messages.unpinAllMessages#f025bc8b peer:InputPeer = messages.AffectedHistory;
```

[`messages.unpinAllMessages`](../../method/messages.unpinAllMessages/README.md)

### Changed 2

```diff
- messages.search#4e17810b flags:# peer:InputPeer q:string from_id:flags.0?InputUser top_msg_id:flags.1?int filter:MessagesFilter min_date:int max_date:int offset_id:int add_offset:int limit:int max_id:int min_id:int hash:int = messages.Messages;
+ messages.search#c352eec flags:# peer:InputPeer q:string from_id:flags.0?InputPeer top_msg_id:flags.1?int filter:MessagesFilter min_date:int max_date:int offset_id:int add_offset:int limit:int max_id:int min_id:int hash:int = messages.Messages;
- messages.updatePinnedMessage#d2aaf7ec flags:# silent:flags.0?true peer:InputPeer id:int = Updates;
+ messages.updatePinnedMessage#d2aaf7ec flags:# silent:flags.0?true unpin:flags.1?true pm_oneside:flags.2?true peer:InputPeer id:int = Updates;
```

[`messages.search`](../../method/messages.search/README.md) , [`messages.updatePinnedMessage`](../../method/messages.updatePinnedMessage/README.md)

## Constructors `+6 ~9 -3`

### Added 6

```diff
+ channelParticipantLeft#c3c6796b user_id:int = ChannelParticipant;
+ channelParticipantsMentions#e04b5ceb flags:# q:flags.0?string top_msg_id:flags.1?int = ChannelParticipantsFilter;
+ inputMessagesFilterPinned#1bb00451 = MessagesFilter;
+ messageActionGeoProximityReached#98e0d697 from_id:Peer to_id:Peer distance:int = MessageAction;
+ updatePinnedChannelMessages#8588878b flags:# pinned:flags.0?true channel_id:int messages:Vector<int> pts:int pts_count:int = Update;
+ updatePinnedMessages#ed85eab5 flags:# pinned:flags.0?true peer:Peer messages:Vector<int> pts:int pts_count:int = Update;
```

[`channelParticipantLeft`](../../constructor/channelParticipantLeft/README.md) , [`channelParticipantsMentions`](../../constructor/channelParticipantsMentions/README.md) , [`inputMessagesFilterPinned`](../../constructor/inputMessagesFilterPinned/README.md) , [`messageActionGeoProximityReached`](../../constructor/messageActionGeoProximityReached/README.md) , [`updatePinnedChannelMessages`](../../constructor/updatePinnedChannelMessages/README.md) , [`updatePinnedMessages`](../../constructor/updatePinnedMessages/README.md)

### Changed 9

```diff
- botInlineMessageMediaGeo#b722de65 flags:# geo:GeoPoint period:int reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
+ botInlineMessageMediaGeo#51846fd flags:# geo:GeoPoint heading:flags.0?int period:flags.1?int proximity_notification_radius:flags.3?int reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
- geoPoint#296f104 long:double lat:double access_hash:long = GeoPoint;
+ geoPoint#b2a2f663 flags:# long:double lat:double access_hash:long accuracy_radius:flags.0?int = GeoPoint;
- inputBotInlineMessageMediaGeo#c1b15d65 flags:# geo_point:InputGeoPoint period:int reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
+ inputBotInlineMessageMediaGeo#96929a85 flags:# geo_point:InputGeoPoint heading:flags.0?int period:flags.1?int proximity_notification_radius:flags.3?int reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
- inputGeoPoint#f3b7acc9 lat:double long:double = InputGeoPoint;
+ inputGeoPoint#48222faf flags:# lat:double long:double accuracy_radius:flags.0?int = InputGeoPoint;
- inputMediaGeoLive#ce4e82fd flags:# stopped:flags.0?true geo_point:InputGeoPoint period:flags.1?int = InputMedia;
+ inputMediaGeoLive#971fa843 flags:# stopped:flags.0?true geo_point:InputGeoPoint heading:flags.2?int period:flags.1?int proximity_notification_radius:flags.3?int = InputMedia;
- message#58ae39c9 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true from_scheduled:flags.18?true legacy:flags.19?true edit_hide:flags.21?true id:int from_id:flags.8?Peer peer_id:Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?int reply_to:flags.3?MessageReplyHeader date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int forwards:flags.10?int replies:flags.23?MessageReplies edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long restriction_reason:flags.22?Vector<RestrictionReason> = Message;
+ message#58ae39c9 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true from_scheduled:flags.18?true legacy:flags.19?true edit_hide:flags.21?true pinned:flags.24?true id:int from_id:flags.8?Peer peer_id:Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?int reply_to:flags.3?MessageReplyHeader date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int forwards:flags.10?int replies:flags.23?MessageReplies edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long restriction_reason:flags.22?Vector<RestrictionReason> = Message;
- messageMediaGeoLive#7c3c2609 geo:GeoPoint period:int = MessageMedia;
+ messageMediaGeoLive#b940c666 flags:# geo:GeoPoint heading:flags.0?int period:int proximity_notification_radius:flags.1?int = MessageMedia;
- messages.channelMessages#99262e37 flags:# inexact:flags.1?true pts:int count:int messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Messages;
+ messages.channelMessages#64479808 flags:# inexact:flags.1?true pts:int count:int offset_id_offset:flags.2?int messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Messages;
- messages.messagesSlice#c8edce1e flags:# inexact:flags.1?true count:int next_rate:flags.0?int messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Messages;
+ messages.messagesSlice#3a54685e flags:# inexact:flags.1?true count:int next_rate:flags.0?int offset_id_offset:flags.2?int messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Messages;
```

[`botInlineMessageMediaGeo`](../../constructor/botInlineMessageMediaGeo/README.md) , [`geoPoint`](../../constructor/geoPoint/README.md) , [`inputBotInlineMessageMediaGeo`](../../constructor/inputBotInlineMessageMediaGeo/README.md) , [`inputGeoPoint`](../../constructor/inputGeoPoint/README.md) , [`inputMediaGeoLive`](../../constructor/inputMediaGeoLive/README.md) , [`message`](../../constructor/message/README.md) , [`messageMediaGeoLive`](../../constructor/messageMediaGeoLive/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md)

### Removed 3

```diff
- updateChannelPinnedMessage#98592475 channel_id:int id:int = Update;
- updateChatPinnedMessage#e10db349 chat_id:int id:int version:int = Update;
- updateUserPinnedMessage#4c43da18 user_id:int id:int = Update;
```
