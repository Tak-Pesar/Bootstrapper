[Overview](../../README.md) / [Layers](../../layers.md) / Layer 182

# Layer 182

Compared with layer 181

* Date : 2024-06-30
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/fbbcc21198fb73138d3ac1dcd782526fa803ba48/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 181](../../layer/181/README.md)
* Next : [Layer 183](../../layer/183/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/182/](https://tl.liveproto.dev/layer/182/)

## Methods `+3 ~2`

### Added 3

```diff
+ payments.getStarsRevenueStats#d91ffad6 flags:# dark:flags.0?true peer:InputPeer = payments.StarsRevenueStats;
+ payments.getStarsRevenueWithdrawalUrl#13bbe8b3 peer:InputPeer stars:long password:InputCheckPasswordSRP = payments.StarsRevenueWithdrawalUrl;
+ stories.searchPosts#6cea116a flags:# hashtag:flags.0?string area:flags.1?MediaArea offset:string limit:int = stories.FoundStories;
```

[`payments.getStarsRevenueStats`](../../method/payments.getStarsRevenueStats/README.md) , [`payments.getStarsRevenueWithdrawalUrl`](../../method/payments.getStarsRevenueWithdrawalUrl/README.md) , [`stories.searchPosts`](../../method/stories.searchPosts/README.md)

### Changed 2

```diff
- messages.saveDraft#7ff3b806 flags:# no_webpage:flags.1?true invert_media:flags.6?true reply_to:flags.4?InputReplyTo peer:InputPeer message:string entities:flags.3?Vector<MessageEntity> media:flags.5?InputMedia = Bool;
+ messages.saveDraft#d372c5ce flags:# no_webpage:flags.1?true invert_media:flags.6?true reply_to:flags.4?InputReplyTo peer:InputPeer message:string entities:flags.3?Vector<MessageEntity> media:flags.5?InputMedia effect:flags.7?long = Bool;
- payments.getStarsTransactions#673ac2f9 flags:# inbound:flags.0?true outbound:flags.1?true peer:InputPeer offset:string = payments.StarsStatus;
+ payments.getStarsTransactions#97938d5a flags:# inbound:flags.0?true outbound:flags.1?true ascending:flags.2?true peer:InputPeer offset:string limit:int = payments.StarsStatus;
```

[`messages.saveDraft`](../../method/messages.saveDraft/README.md) , [`payments.getStarsTransactions`](../../method/payments.getStarsTransactions/README.md)

## Constructors `+9 ~4`

### Added 9

```diff
+ foundStory#e87acbc0 peer:Peer story:StoryItem = FoundStory;
+ geoPointAddress#de4c5d93 flags:# country_iso2:string state:flags.0?string city:flags.1?string street:flags.2?string = GeoPointAddress;
+ mediaAreaUrl#37381085 coordinates:MediaAreaCoordinates url:string = MediaArea;
+ payments.starsRevenueStats#c92bb73b revenue_graph:StatsGraph status:StarsRevenueStatus usd_rate:double = payments.StarsRevenueStats;
+ payments.starsRevenueWithdrawalUrl#1dab80b7 url:string = payments.StarsRevenueWithdrawalUrl;
+ starsRevenueStatus#79342946 flags:# withdrawal_enabled:flags.0?true current_balance:long available_balance:long overall_revenue:long next_withdrawal_at:flags.1?int = StarsRevenueStatus;
+ stories.foundStories#e2de7737 flags:# count:int stories:Vector<FoundStory> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = stories.FoundStories;
+ updateBusinessBotCallbackQuery#1ea2fda7 flags:# query_id:long user_id:long connection_id:string message:Message reply_to_message:flags.2?Message chat_instance:long data:flags.0?bytes = Update;
+ updateStarsRevenueStatus#a584b019 peer:Peer status:StarsRevenueStatus = Update;
```

[`foundStory`](../../constructor/foundStory/README.md) , [`geoPointAddress`](../../constructor/geoPointAddress/README.md) , [`mediaAreaUrl`](../../constructor/mediaAreaUrl/README.md) , [`payments.starsRevenueStats`](../../constructor/payments.starsRevenueStats/README.md) , [`payments.starsRevenueWithdrawalUrl`](../../constructor/payments.starsRevenueWithdrawalUrl/README.md) , [`starsRevenueStatus`](../../constructor/starsRevenueStatus/README.md) , [`stories.foundStories`](../../constructor/stories.foundStories/README.md) , [`updateBusinessBotCallbackQuery`](../../constructor/updateBusinessBotCallbackQuery/README.md) , [`updateStarsRevenueStatus`](../../constructor/updateStarsRevenueStatus/README.md)

### Changed 4

```diff
- draftMessage#3fccf7ef flags:# no_webpage:flags.1?true invert_media:flags.6?true reply_to:flags.4?InputReplyTo message:string entities:flags.3?Vector<MessageEntity> media:flags.5?InputMedia date:int = DraftMessage;
+ draftMessage#2d65321f flags:# no_webpage:flags.1?true invert_media:flags.6?true reply_to:flags.4?InputReplyTo message:string entities:flags.3?Vector<MessageEntity> media:flags.5?InputMedia date:int effect:flags.7?long = DraftMessage;
- mediaAreaCoordinates#3d1ea4e x:double y:double w:double h:double rotation:double = MediaAreaCoordinates;
+ mediaAreaCoordinates#cfc9e002 flags:# x:double y:double w:double h:double rotation:double radius:flags.0?double = MediaAreaCoordinates;
- mediaAreaGeoPoint#df8b3b22 coordinates:MediaAreaCoordinates geo:GeoPoint = MediaArea;
+ mediaAreaGeoPoint#cad5452d flags:# coordinates:MediaAreaCoordinates geo:GeoPoint address:flags.0?GeoPointAddress = MediaArea;
- starsTransaction#cc7079b2 flags:# refund:flags.3?true id:string stars:long date:int peer:StarsTransactionPeer title:flags.0?string description:flags.1?string photo:flags.2?WebDocument = StarsTransaction;
+ starsTransaction#aa00c898 flags:# refund:flags.3?true pending:flags.4?true failed:flags.6?true id:string stars:long date:int peer:StarsTransactionPeer title:flags.0?string description:flags.1?string photo:flags.2?WebDocument transaction_date:flags.5?int transaction_url:flags.5?string = StarsTransaction;
```

[`draftMessage`](../../constructor/draftMessage/README.md) , [`mediaAreaCoordinates`](../../constructor/mediaAreaCoordinates/README.md) , [`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md) , [`starsTransaction`](../../constructor/starsTransaction/README.md)

## Types `+6`

### Added 6

[`FoundStory`](../../type/FoundStory/README.md) , [`GeoPointAddress`](../../type/GeoPointAddress/README.md) , [`payments.StarsRevenueStats`](../../type/payments.StarsRevenueStats/README.md) , [`payments.StarsRevenueWithdrawalUrl`](../../type/payments.StarsRevenueWithdrawalUrl/README.md) , [`StarsRevenueStatus`](../../type/StarsRevenueStatus/README.md) , [`stories.FoundStories`](../../type/stories.FoundStories/README.md)
