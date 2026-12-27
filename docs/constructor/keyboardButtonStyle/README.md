[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / keyboardButtonStyle

# keyboardButtonStyle

This constructor allows setting a custom background color and custom emoji label for a button, see here for more info

```tl
keyboardButtonStyle#4fdd3430 flags:# bg_primary:flags.0?true bg_danger:flags.1?true bg_success:flags.2?true icon:flags.3?long = KeyboardButtonStyle;
```

* ID : `#4fdd3430`
* Schema : API , Layer 233
* Added : [Layer 222](../../layer/222/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/keyboardButtonStyle/](https://tl.liveproto.dev/constructor/keyboardButtonStyle/)
* Telegram docs : [core.telegram.org/constructor/keyboardButtonStyle](https://core.telegram.org/constructor/keyboardButtonStyle)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `bg_primary` | `true` | Flag `flags.0` | A dark blue color, recommended for main actions |
| `bg_danger` | `true` | Flag `flags.1` | A red color, recommended for destructive actions |
| `bg_success` | `true` | Flag `flags.2` | A green color, recommended for positive actions |
| `icon` | `long` | Optional `flags.3` | The ID of a custom emoji to be displayed before the button's label |

## Type

[`KeyboardButtonStyle`](../../type/KeyboardButtonStyle/README.md)

## Related

[`keyboardButton`](../../constructor/keyboardButton/README.md) , [`keyboardButtonRow`](../../constructor/keyboardButtonRow/README.md) , [`keyboardInlineButton`](../../constructor/keyboardInlineButton/README.md) , [`richButtonStyle`](../../constructor/richButtonStyle/README.md) , [`keyboardInlineButtonRow`](../../constructor/keyboardInlineButtonRow/README.md) , [`pageButton`](../../constructor/pageButton/README.md) , [`textButton`](../../constructor/textButton/README.md) , [`botMenuButton`](../../constructor/botMenuButton/README.md)

## Layer history

* [Layer 222](../../layer/222/README.md) : Added
