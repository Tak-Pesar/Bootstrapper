[Overview](../../README.md) / [Layers](../../layers.md) / Layer 113

# Layer 113

Compared with layer 112

* Date : 2020-04-30
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/266c1531ceb61a9b91e7c067ba2702d8295966b3/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 112](../../layer/112/README.md)
* Next : [Layer 114](../../layer/114/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/113/](https://tl.liveproto.dev/layer/113/)

## Methods `+2 ~1 -1`

### Added 2

```diff
+ help.getPromoData#c0977421 = help.PromoData;
+ help.hidePromoData#1e251c95 peer:InputPeer = Bool;
```

[`help.getPromoData`](../../method/help.getPromoData/README.md) , [`help.hidePromoData`](../../method/help.hidePromoData/README.md)

### Changed 1

```diff
- stats.getBroadcastStats#e6300dba flags:# dark:flags.0?true channel:InputChannel tz_offset:int = stats.BroadcastStats;
+ stats.getBroadcastStats#ab42441a flags:# dark:flags.0?true channel:InputChannel = stats.BroadcastStats;
```

[`stats.getBroadcastStats`](../../method/stats.getBroadcastStats/README.md)

### Removed 1

```diff
- help.getProxyData#3d7758e1 = help.ProxyData;
```

## Constructors `+2 ~1 -2`

### Added 2

```diff
+ help.promoData#8c39793f flags:# proxy:flags.0?true expires:int peer:Peer chats:Vector<Chat> users:Vector<User> psa_type:flags.1?string psa_message:flags.2?string = help.PromoData;
+ help.promoDataEmpty#98f6ac75 expires:int = help.PromoData;
```

[`help.promoData`](../../constructor/help.promoData/README.md) , [`help.promoDataEmpty`](../../constructor/help.promoDataEmpty/README.md)

### Changed 1

```diff
- messageFwdHeader#ec338270 flags:# from_id:flags.0?int from_name:flags.5?string date:int channel_id:flags.1?int channel_post:flags.2?int post_author:flags.3?string saved_from_peer:flags.4?Peer saved_from_msg_id:flags.4?int = MessageFwdHeader;
+ messageFwdHeader#353a686b flags:# from_id:flags.0?int from_name:flags.5?string date:int channel_id:flags.1?int channel_post:flags.2?int post_author:flags.3?string saved_from_peer:flags.4?Peer saved_from_msg_id:flags.4?int psa_type:flags.6?string = MessageFwdHeader;
```

[`messageFwdHeader`](../../constructor/messageFwdHeader/README.md)

### Removed 2

```diff
- help.proxyDataEmpty#e09e1fb8 expires:int = help.ProxyData;
- help.proxyDataPromo#2bf7ee23 expires:int peer:Peer chats:Vector<Chat> users:Vector<User> = help.ProxyData;
```

## Types `+1 -1`

### Added 1

[`help.PromoData`](../../type/help.PromoData/README.md)

### Removed 1

`help.ProxyData`
