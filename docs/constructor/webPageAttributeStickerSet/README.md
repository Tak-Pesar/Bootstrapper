[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / webPageAttributeStickerSet

# webPageAttributeStickerSet

Contains info about a stickerset , for a [webPage](../../constructor/webPage/README.md) preview of a stickerset deep link (the [webPage](../../constructor/webPage/README.md) will have a type of telegram\_stickerset)

```tl
webPageAttributeStickerSet#50cc03d3 flags:# emojis:flags.0?true text_color:flags.1?true stickers:Vector<Document> = WebPageAttribute;
```

* ID : `#50cc03d3`
* Schema : API , Layer 233
* Added : [Layer 178](../../layer/178/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/webPageAttributeStickerSet/](https://tl.liveproto.dev/constructor/webPageAttributeStickerSet/)
* Telegram docs : [core.telegram.org/constructor/webPageAttributeStickerSet](https://core.telegram.org/constructor/webPageAttributeStickerSet)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `emojis` | `true` | Flag `flags.0` | Whether this i s a custom emoji stickerset |
| `text_color` | `true` | Flag `flags.1` | Whether the color of this TGS custom emoji stickerset should be changed to the text color when used in messages, the accent color if used as emoji status, white on chat photos, or another appropriate color based on context |
| `stickers` | `Vector<`[`Document`](../../type/Document/README.md)`>` | Required | A subset of the stickerset in the stickerset |

## Type

[`WebPageAttribute`](../../type/WebPageAttribute/README.md)

Other constructors of this type : [`webPageAttributeTheme`](../../constructor/webPageAttributeTheme/README.md) , [`webPageAttributeStory`](../../constructor/webPageAttributeStory/README.md) , [`webPageAttributeUniqueStarGift`](../../constructor/webPageAttributeUniqueStarGift/README.md) , [`webPageAttributeStarGiftCollection`](../../constructor/webPageAttributeStarGiftCollection/README.md) , [`webPageAttributeStarGiftAuction`](../../constructor/webPageAttributeStarGiftAuction/README.md) , [`webPageAttributeAiComposeTone`](../../constructor/webPageAttributeAiComposeTone/README.md)

## Related

[`webPageAttributeStory`](../../constructor/webPageAttributeStory/README.md) , [`webPageAttributeTheme`](../../constructor/webPageAttributeTheme/README.md) , [`webPageAttributeAiComposeTone`](../../constructor/webPageAttributeAiComposeTone/README.md) , [`webPageAttributeStarGiftAuction`](../../constructor/webPageAttributeStarGiftAuction/README.md) , [`webPageAttributeStarGiftCollection`](../../constructor/webPageAttributeStarGiftCollection/README.md) , [`webPageAttributeUniqueStarGift`](../../constructor/webPageAttributeUniqueStarGift/README.md) , [`webPage`](../../constructor/webPage/README.md) , [`documentAttributeSticker`](../../constructor/documentAttributeSticker/README.md)

## Layer history

* [Layer 178](../../layer/178/README.md) : Added
