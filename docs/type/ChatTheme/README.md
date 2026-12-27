[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ChatTheme

# ChatTheme

A chat theme

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ChatTheme/](https://tl.liveproto.dev/type/ChatTheme/)
* Telegram docs : [core.telegram.org/type/ChatTheme](https://core.telegram.org/type/ChatTheme)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`chatTheme`](../../constructor/chatTheme/README.md) | `#c3dffc04` | A chat theme |
| [`chatThemeUniqueGift`](../../constructor/chatThemeUniqueGift/README.md) | `#3458f9c8` | A chat theme based on a collectible gift |

## Signature

```tl
chatTheme#c3dffc04 emoticon:string = ChatTheme;
chatThemeUniqueGift#3458f9c8 gift:StarGift theme_settings:Vector<ThemeSettings> = ChatTheme;
```

## Used by

### Contained in 3

[`account.chatThemes`](../../constructor/account.chatThemes/README.md) , [`messageActionSetChatTheme`](../../constructor/messageActionSetChatTheme/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Layer history

* [Layer 214](../../layer/214/README.md) : Added
* [Layer 134](../../layer/134/README.md) : Removed
* [Layer 132](../../layer/132/README.md) : Added
