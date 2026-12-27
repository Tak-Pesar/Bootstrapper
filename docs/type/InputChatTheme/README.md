[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputChatTheme

# InputChatTheme

Specifies a chat theme

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputChatTheme/](https://tl.liveproto.dev/type/InputChatTheme/)
* Telegram docs : [core.telegram.org/type/InputChatTheme](https://core.telegram.org/type/InputChatTheme)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputChatThemeEmpty`](../../constructor/inputChatThemeEmpty/README.md) | `#83268483` | Remove any currently configured theme |
| [`inputChatTheme`](../../constructor/inputChatTheme/README.md) | `#c93de95c` | Set an emoji-based chat theme, returned by account.getChatThemes |
| [`inputChatThemeUniqueGift`](../../constructor/inputChatThemeUniqueGift/README.md) | `#87e5dfe4` | Set a theme based on an owned or hosted collectible gift , returned by account.getUniqueGiftChatThemes |

## Signature

```tl
inputChatThemeEmpty#83268483 = InputChatTheme;
inputChatTheme#c93de95c emoticon:string = InputChatTheme;
inputChatThemeUniqueGift#87e5dfe4 slug:string = InputChatTheme;
```

## Used by

### Accepted by 1

[`messages.setChatTheme`](../../method/messages.setChatTheme/README.md)

## Layer history

* [Layer 214](../../layer/214/README.md) : Added
