[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / WebPageAttribute

# WebPageAttribute

Webpage attributes

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/WebPageAttribute/](https://tl.liveproto.dev/type/WebPageAttribute/)
* Telegram docs : [core.telegram.org/type/WebPageAttribute](https://core.telegram.org/type/WebPageAttribute)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`webPageAttributeTheme`](../../constructor/webPageAttributeTheme/README.md) | `#54b56617` | Page theme |
| [`webPageAttributeStory`](../../constructor/webPageAttributeStory/README.md) | `#2e94c3e7` | Webpage preview of a Telegram story |
| [`webPageAttributeStickerSet`](../../constructor/webPageAttributeStickerSet/README.md) | `#50cc03d3` | Contains info about a stickerset , for a webPage preview of a stickerset deep link (the webPage will have a type of telegram\_stickerset) |
| [`webPageAttributeUniqueStarGift`](../../constructor/webPageAttributeUniqueStarGift/README.md) | `#cf6f6db8` | Contains info about collectible gift for a webPage preview of a collectible gift (the webPage will have a type of telegram\_nft) |
| [`webPageAttributeStarGiftCollection`](../../constructor/webPageAttributeStarGiftCollection/README.md) | `#31cad303` | Contains info about a gift collection for a webPage preview of a gift collection (the webPage will have a type of telegram\_collection) |
| [`webPageAttributeStarGiftAuction`](../../constructor/webPageAttributeStarGiftAuction/README.md) | `#01c641c2` | Contains info about a collectible gift auction for a webPage preview of an auction (the webPage will have a type of telegram\_auction) |
| [`webPageAttributeAiComposeTone`](../../constructor/webPageAttributeAiComposeTone/README.md) | `#7781fe18` | Webpage attribute attached to a webPage of type telegram\_aicomposetone, generated when previewing a shared AI composer tone via an AI compose tone li… |

## Signature

```tl
webPageAttributeTheme#54b56617 flags:# documents:flags.0?Vector<Document> settings:flags.1?ThemeSettings = WebPageAttribute;
webPageAttributeStory#2e94c3e7 flags:# peer:Peer id:int story:flags.0?StoryItem = WebPageAttribute;
webPageAttributeStickerSet#50cc03d3 flags:# emojis:flags.0?true text_color:flags.1?true stickers:Vector<Document> = WebPageAttribute;
webPageAttributeUniqueStarGift#cf6f6db8 gift:StarGift = WebPageAttribute;
webPageAttributeStarGiftCollection#31cad303 icons:Vector<Document> = WebPageAttribute;
webPageAttributeStarGiftAuction#1c641c2 gift:StarGift end_date:int = WebPageAttribute;
webPageAttributeAiComposeTone#7781fe18 emoji_id:long = WebPageAttribute;
```

## Used by

### Contained in 1

[`webPage`](../../constructor/webPage/README.md)

## Layer history

* [Layer 108](../../layer/108/README.md) : Added
