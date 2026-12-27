[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chatThemeUniqueGift

# chatThemeUniqueGift

A chat theme based on a collectible gift

```tl
chatThemeUniqueGift#3458f9c8 gift:StarGift theme_settings:Vector<ThemeSettings> = ChatTheme;
```

* ID : `#3458f9c8`
* Schema : API , Layer 233
* Added : [Layer 214](../../layer/214/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatThemeUniqueGift/](https://tl.liveproto.dev/constructor/chatThemeUniqueGift/)
* Telegram docs : [core.telegram.org/constructor/chatThemeUniqueGift](https://core.telegram.org/constructor/chatThemeUniqueGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `gift` | [`StarGift`](../../type/StarGift/README.md) | Required | The owned or hosted collectible gift on which this theme is based, as a [starGiftUnique](../../constructor/starGiftUnique/README.md) constructor |
| `theme_settings` | `Vector<`[`ThemeSettings`](../../type/ThemeSettings/README.md)`>` | Required | Theme settings |

## Type

[`ChatTheme`](../../type/ChatTheme/README.md)

Other constructors of this type : [`chatTheme`](../../constructor/chatTheme/README.md)

## Related

[`inputChatThemeUniqueGift`](../../constructor/inputChatThemeUniqueGift/README.md) , [`chatTheme`](../../constructor/chatTheme/README.md) , [`inputChatTheme`](../../constructor/inputChatTheme/README.md) , [`shareThemeGift`](../../constructor/shareThemeGift/README.md) , [`starGiftUnique`](../../constructor/starGiftUnique/README.md) , [`inputChatThemeEmpty`](../../constructor/inputChatThemeEmpty/README.md) , [`inputShareThemeGift`](../../constructor/inputShareThemeGift/README.md) , [`inputSavedStarGiftChat`](../../constructor/inputSavedStarGiftChat/README.md)

## Layer history

* [Layer 214](../../layer/214/README.md) : Added
