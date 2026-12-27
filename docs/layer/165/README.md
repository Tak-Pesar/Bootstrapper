[Overview](../../README.md) / [Layers](../../layers.md) / Layer 165

# Layer 165

Compared with layer 164

* Date : 2023-09-28
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/4cb5bea69b5b917fae99126308761415d1f57762/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 164](../../layer/164/README.md)
* Next : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/165/](https://tl.liveproto.dev/layer/165/)

## Methods `~1`

### Changed 1

```diff
- messages.getWebPage#32ca8f91 url:string hash:int = WebPage;
+ messages.getWebPage#8d9692a3 url:string hash:int = messages.WebPage;
```

[`messages.getWebPage`](../../method/messages.getWebPage/README.md)

## Constructors `+1 ~1`

### Added 1

```diff
+ messages.webPage#fd5e12bd webpage:WebPage chats:Vector<Chat> users:Vector<User> = messages.WebPage;
```

[`messages.webPage`](../../constructor/messages.webPage/README.md)

### Changed 1

```diff
- stories.boostsStatus#66ea1fef flags:# my_boost:flags.2?true level:int current_level_boosts:int boosts:int next_level_boosts:flags.0?int premium_audience:flags.1?StatsPercentValue = stories.BoostsStatus;
+ stories.boostsStatus#e5c1aa5c flags:# my_boost:flags.2?true level:int current_level_boosts:int boosts:int next_level_boosts:flags.0?int premium_audience:flags.1?StatsPercentValue boost_url:string = stories.BoostsStatus;
```

## Types `+1`

### Added 1

[`messages.WebPage`](../../type/messages.WebPage/README.md)
