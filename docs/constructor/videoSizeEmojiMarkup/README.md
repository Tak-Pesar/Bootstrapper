[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / videoSizeEmojiMarkup

# videoSizeEmojiMarkup

An animated profile picture based on a custom emoji sticker

```tl
videoSizeEmojiMarkup#f85c413c emoji_id:long background_colors:Vector<int> = VideoSize;
```

* ID : `#f85c413c`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/videoSizeEmojiMarkup/](https://tl.liveproto.dev/constructor/videoSizeEmojiMarkup/)
* Telegram docs : [core.telegram.org/constructor/videoSizeEmojiMarkup](https://core.telegram.org/constructor/videoSizeEmojiMarkup)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `emoji_id` | `long` | Required | Custom emoji ID: the custom emoji sticker is shown at the center of the profile picture and occupies at most 67% of it |
| `background_colors` | `Vector<int>` | Required | 1, 2, 3 or 4 RBG-24 colors used to generate a solid (1), gradient (2) or freeform gradient (3, 4) background, similar to how fill wallpapers are generated. The rotation angle for gradient backgrounds is 0 |

## Type

[`VideoSize`](../../type/VideoSize/README.md)

Other constructors of this type : [`videoSize`](../../constructor/videoSize/README.md) , [`videoSizeStickerMarkup`](../../constructor/videoSizeStickerMarkup/README.md)

## Related

[`videoSizeStickerMarkup`](../../constructor/videoSizeStickerMarkup/README.md) , [`videoSize`](../../constructor/videoSize/README.md) , [`emojiGroup`](../../constructor/emojiGroup/README.md) , [`emojiKeyword`](../../constructor/emojiKeyword/README.md) , [`emojiLanguage`](../../constructor/emojiLanguage/README.md) , [`emojiList`](../../constructor/emojiList/README.md) , [`emojiStatus`](../../constructor/emojiStatus/README.md) , [`emojiURL`](../../constructor/emojiURL/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
