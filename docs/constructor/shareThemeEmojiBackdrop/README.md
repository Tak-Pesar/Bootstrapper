[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / shareThemeEmojiBackdrop

# shareThemeEmojiBackdrop

```tl
shareThemeEmojiBackdrop#64b334e1 flags:# backdrop_id:flags.0?int emojis:flags.1?Vector<Reaction> = ShareTheme;
```

* ID : `#64b334e1`
* Schema : API , Layer 233
* Added : [Layer 232](../../layer/232/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/shareThemeEmojiBackdrop/](https://tl.liveproto.dev/constructor/shareThemeEmojiBackdrop/)
* Telegram docs : [core.telegram.org/constructor/shareThemeEmojiBackdrop](https://core.telegram.org/constructor/shareThemeEmojiBackdrop)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `backdrop_id` | `int` | Optional `flags.0` |  |
| `emojis` | `Vector<`[`Reaction`](../../type/Reaction/README.md)`>` | Optional `flags.1` |  |

## Type

[`ShareTheme`](../../type/ShareTheme/README.md)

Other constructors of this type : [`shareThemeDefault`](../../constructor/shareThemeDefault/README.md) , [`shareThemeGift`](../../constructor/shareThemeGift/README.md) , [`inputShareThemeGift`](../../constructor/inputShareThemeGift/README.md)

## Related

[`shareThemeBackdrops`](../../constructor/shareThemeBackdrops/README.md) , [`shareThemeBackdropOption`](../../constructor/shareThemeBackdropOption/README.md) , [`shareThemeBackdropsNotModified`](../../constructor/shareThemeBackdropsNotModified/README.md) , [`shareThemeDefault`](../../constructor/shareThemeDefault/README.md) , [`shareThemeGift`](../../constructor/shareThemeGift/README.md) , [`inputShareThemeGift`](../../constructor/inputShareThemeGift/README.md) , [`theme`](../../constructor/theme/README.md) , [`chatTheme`](../../constructor/chatTheme/README.md)

## Layer history

* [Layer 232](../../layer/232/README.md) : Added
