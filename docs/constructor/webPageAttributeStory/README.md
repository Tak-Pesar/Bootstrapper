[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / webPageAttributeStory

# webPageAttributeStory

Webpage preview of a Telegram story

```tl
webPageAttributeStory#2e94c3e7 flags:# peer:Peer id:int story:flags.0?StoryItem = WebPageAttribute;
```

* ID : `#2e94c3e7`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/webPageAttributeStory/](https://tl.liveproto.dev/constructor/webPageAttributeStory/)
* Telegram docs : [core.telegram.org/constructor/webPageAttributeStory](https://core.telegram.org/constructor/webPageAttributeStory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | Peer that posted the story |
| `id` | `int` | Required | Story ID |
| `story` | [`StoryItem`](../../type/StoryItem/README.md) | Optional `flags.0` | May contain the story, if not the story should be fetched when and if needed using [stories.getStoriesByID](../../method/stories.getStoriesByID/README.md) with the above id and peer |

## Type

[`WebPageAttribute`](../../type/WebPageAttribute/README.md)

Other constructors of this type : [`webPageAttributeTheme`](../../constructor/webPageAttributeTheme/README.md) , [`webPageAttributeStickerSet`](../../constructor/webPageAttributeStickerSet/README.md) , [`webPageAttributeUniqueStarGift`](../../constructor/webPageAttributeUniqueStarGift/README.md) , [`webPageAttributeStarGiftCollection`](../../constructor/webPageAttributeStarGiftCollection/README.md) , [`webPageAttributeStarGiftAuction`](../../constructor/webPageAttributeStarGiftAuction/README.md) , [`webPageAttributeAiComposeTone`](../../constructor/webPageAttributeAiComposeTone/README.md)

## Related

[`webPageAttributeTheme`](../../constructor/webPageAttributeTheme/README.md) , [`webPageAttributeStickerSet`](../../constructor/webPageAttributeStickerSet/README.md) , [`webPageAttributeAiComposeTone`](../../constructor/webPageAttributeAiComposeTone/README.md) , [`webPageAttributeStarGiftAuction`](../../constructor/webPageAttributeStarGiftAuction/README.md) , [`webPageAttributeStarGiftCollection`](../../constructor/webPageAttributeStarGiftCollection/README.md) , [`webPageAttributeUniqueStarGift`](../../constructor/webPageAttributeUniqueStarGift/README.md) , [`webPage`](../../constructor/webPage/README.md) , [`updateWebPage`](../../constructor/updateWebPage/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
