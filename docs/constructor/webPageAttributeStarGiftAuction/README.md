[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / webPageAttributeStarGiftAuction

# webPageAttributeStarGiftAuction

Contains info about a collectible gift auction for a [webPage](../../constructor/webPage/README.md) preview of an auction (the [webPage](../../constructor/webPage/README.md) will have a type of telegram\_auction)

```tl
webPageAttributeStarGiftAuction#1c641c2 gift:StarGift end_date:int = WebPageAttribute;
```

* ID : `#01c641c2`
* Schema : API , Layer 233
* Added : [Layer 218](../../layer/218/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/webPageAttributeStarGiftAuction/](https://tl.liveproto.dev/constructor/webPageAttributeStarGiftAuction/)
* Telegram docs : [core.telegram.org/constructor/webPageAttributeStarGiftAuction](https://core.telegram.org/constructor/webPageAttributeStarGiftAuction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `gift` | [`StarGift`](../../type/StarGift/README.md) | Required | The gift linked to the auction |
| `end_date` | `int` | Required | Date when the auction will end (UNIX timestamp) |

## Type

[`WebPageAttribute`](../../type/WebPageAttribute/README.md)

Other constructors of this type : [`webPageAttributeTheme`](../../constructor/webPageAttributeTheme/README.md) , [`webPageAttributeStory`](../../constructor/webPageAttributeStory/README.md) , [`webPageAttributeStickerSet`](../../constructor/webPageAttributeStickerSet/README.md) , [`webPageAttributeUniqueStarGift`](../../constructor/webPageAttributeUniqueStarGift/README.md) , [`webPageAttributeStarGiftCollection`](../../constructor/webPageAttributeStarGiftCollection/README.md) , [`webPageAttributeAiComposeTone`](../../constructor/webPageAttributeAiComposeTone/README.md)

## Related

[`webPageAttributeStarGiftCollection`](../../constructor/webPageAttributeStarGiftCollection/README.md) , [`webPageAttributeUniqueStarGift`](../../constructor/webPageAttributeUniqueStarGift/README.md) , [`inputStarGiftAuction`](../../constructor/inputStarGiftAuction/README.md) , [`starGiftAttributeBackdrop`](../../constructor/starGiftAttributeBackdrop/README.md) , [`starGiftAttributeCounter`](../../constructor/starGiftAttributeCounter/README.md) , [`starGiftAttributeModel`](../../constructor/starGiftAttributeModel/README.md) , [`starGiftAttributePattern`](../../constructor/starGiftAttributePattern/README.md) , [`starGiftAttributeRarity`](../../constructor/starGiftAttributeRarity/README.md)

## Layer history

* [Layer 220](../../layer/220/README.md) : Changed
* [Layer 218](../../layer/218/README.md) : Added
