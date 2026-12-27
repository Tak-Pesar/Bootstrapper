[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / keyboardButton

# keyboardButton

Bot keyboard button

```tl
keyboardButton#2f67a72f flags:# style:flags.10?KeyboardButtonStyle text:string type:ButtonType = KeyboardButton;
```

* ID : `#2f67a72f`
* Schema : API , Layer 233
* Added : [Layer 31](../../layer/31/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/keyboardButton/](https://tl.liveproto.dev/constructor/keyboardButton/)
* Telegram docs : [core.telegram.org/constructor/keyboardButton](https://core.telegram.org/constructor/keyboardButton)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `style` | [`KeyboardButtonStyle`](../../type/KeyboardButtonStyle/README.md) | Optional `flags.10` | Button style, see here for more info on button styles |
| `text` | `string` | Required | Button text |
| `type` | [`ButtonType`](../../type/ButtonType/README.md) | Required |  |

## Type

[`KeyboardButton`](../../type/KeyboardButton/README.md)

## Related

[`keyboardButtonRow`](../../constructor/keyboardButtonRow/README.md) , [`keyboardButtonStyle`](../../constructor/keyboardButtonStyle/README.md) , [`keyboardInlineButton`](../../constructor/keyboardInlineButton/README.md) , [`keyboardInlineButtonRow`](../../constructor/keyboardInlineButtonRow/README.md) , [`pageButton`](../../constructor/pageButton/README.md) , [`textButton`](../../constructor/textButton/README.md) , [`botMenuButton`](../../constructor/botMenuButton/README.md) , [`buttonTypeDefault`](../../constructor/buttonTypeDefault/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Changed
* [Layer 222](../../layer/222/README.md) : Changed
* [Layer 31](../../layer/31/README.md) : Added
