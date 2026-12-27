[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ShareTheme

# ShareTheme

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ShareTheme/](https://tl.liveproto.dev/type/ShareTheme/)
* Telegram docs : [core.telegram.org/type/ShareTheme](https://core.telegram.org/type/ShareTheme)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`shareThemeDefault`](../../constructor/shareThemeDefault/README.md) | `#95ace84f` |  |
| [`shareThemeEmojiBackdrop`](../../constructor/shareThemeEmojiBackdrop/README.md) | `#64b334e1` |  |
| [`shareThemeGift`](../../constructor/shareThemeGift/README.md) | `#ebece66d` |  |
| [`inputShareThemeGift`](../../constructor/inputShareThemeGift/README.md) | `#3fb92b5b` |  |

## Signature

```tl
shareThemeDefault#95ace84f = ShareTheme;
shareThemeEmojiBackdrop#64b334e1 flags:# backdrop_id:flags.0?int emojis:flags.1?Vector<Reaction> = ShareTheme;
shareThemeGift#ebece66d stargift:StarGift = ShareTheme;
inputShareThemeGift#3fb92b5b stargift:InputSavedStarGift = ShareTheme;
```

## Used by

### Accepted by 1

[`messages.setShareTheme`](../../method/messages.setShareTheme/README.md)

### Contained in 2

[`channelFull`](../../constructor/channelFull/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Layer history

* [Layer 232](../../layer/232/README.md) : Added
