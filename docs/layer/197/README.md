[Overview](../../README.md) / [Layers](../../layers.md) / Layer 197

# Layer 197

Compared with layer 196

* Date : 2025-01-22
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/ba34d92cd3fdb70ccef677dd2c7b39c43294bbb9/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 196](../../layer/196/README.md)
* Next : [Layer 198](../../layer/198/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/197/](https://tl.liveproto.dev/layer/197/)

## Methods `+1 ~2`

### Added 1

```diff
+ payments.getUniqueStarGift#a1974d72 slug:string = payments.UniqueStarGift;
```

[`payments.getUniqueStarGift`](../../method/payments.getUniqueStarGift/README.md)

### Changed 2

```diff
- bots.getBotRecommendations#2855be61 flags:# bot:InputUser = users.Users;
+ bots.getBotRecommendations#a1b70815 bot:InputUser = users.Users;
- messages.getWebPagePreview#8b68b0cc flags:# message:string entities:flags.3?Vector<MessageEntity> = MessageMedia;
+ messages.getWebPagePreview#570d6f6f flags:# message:string entities:flags.3?Vector<MessageEntity> = messages.WebPagePreview;
```

[`bots.getBotRecommendations`](../../method/bots.getBotRecommendations/README.md) , [`messages.getWebPagePreview`](../../method/messages.getWebPagePreview/README.md)

## Constructors `+4 ~1`

### Added 4

```diff
+ mediaAreaStarGift#5787686d coordinates:MediaAreaCoordinates slug:string = MediaArea;
+ messages.webPagePreview#b53e8b21 media:MessageMedia users:Vector<User> = messages.WebPagePreview;
+ payments.uniqueStarGift#caa2f60b gift:StarGift users:Vector<User> = payments.UniqueStarGift;
+ webPageAttributeUniqueStarGift#cf6f6db8 gift:StarGift = WebPageAttribute;
```

[`mediaAreaStarGift`](../../constructor/mediaAreaStarGift/README.md) , [`messages.webPagePreview`](../../constructor/messages.webPagePreview/README.md) , [`payments.uniqueStarGift`](../../constructor/payments.uniqueStarGift/README.md) , [`webPageAttributeUniqueStarGift`](../../constructor/webPageAttributeUniqueStarGift/README.md)

### Changed 1

```diff
- starGiftUnique#6a1407cd id:long title:string num:int owner_id:long attributes:Vector<StarGiftAttribute> availability_issued:int availability_total:int = StarGift;
+ starGiftUnique#3482f322 flags:# id:long title:string slug:string num:int owner_id:flags.0?long owner_name:flags.1?string attributes:Vector<StarGiftAttribute> availability_issued:int availability_total:int = StarGift;
```

[`starGiftUnique`](../../constructor/starGiftUnique/README.md)

## Types `+2`

### Added 2

[`messages.WebPagePreview`](../../type/messages.WebPagePreview/README.md) , [`payments.UniqueStarGift`](../../type/payments.UniqueStarGift/README.md)
