[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / KeyboardButton

# KeyboardButton

Bot or inline keyboard buttons

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/KeyboardButton/](https://tl.liveproto.dev/type/KeyboardButton/)
* Telegram docs : [core.telegram.org/type/KeyboardButton](https://core.telegram.org/type/KeyboardButton)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`keyboardButton`](../../constructor/keyboardButton/README.md) | `#2f67a72f` | Bot keyboard button |

## Signature

```tl
keyboardButton#2f67a72f flags:# style:flags.10?KeyboardButtonStyle text:string type:ButtonType = KeyboardButton;
```

## Used by

### Returned by 1

[`bots.getRequestedWebViewButton`](../../method/bots.getRequestedWebViewButton/README.md)

### Accepted by 1

[`bots.requestWebViewButton`](../../method/bots.requestWebViewButton/README.md)

### Contained in 1

[`keyboardButtonRow`](../../constructor/keyboardButtonRow/README.md)

## Layer history

* [Layer 31](../../layer/31/README.md) : Added
