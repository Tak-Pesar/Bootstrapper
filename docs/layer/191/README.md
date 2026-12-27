[Overview](../../README.md) / [Layers](../../layers.md) / Layer 191

# Layer 191

Compared with layer 190

* Date : 2024-10-26
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/f2a92c9122805991855c8da8a83658e3c80db489/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 190](../../layer/190/README.md)
* Next : [Layer 192](../../layer/192/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/191/](https://tl.liveproto.dev/layer/191/)

## Constructors `~1`

### Changed 1

```diff
- starGift#aea174ee flags:# limited:flags.0?true id:long sticker:Document stars:long availability_remains:flags.0?int availability_total:flags.0?int convert_stars:long = StarGift;
+ starGift#49c577cd flags:# limited:flags.0?true sold_out:flags.1?true id:long sticker:Document stars:long availability_remains:flags.0?int availability_total:flags.0?int convert_stars:long first_sale_date:flags.1?int last_sale_date:flags.1?int = StarGift;
```

[`starGift`](../../constructor/starGift/README.md)
