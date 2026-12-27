[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / Theme

# Theme

Cloud theme

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/Theme/](https://tl.liveproto.dev/type/Theme/)
* Telegram docs : [core.telegram.org/type/Theme](https://core.telegram.org/type/Theme)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`theme`](../../constructor/theme/README.md) | `#a00e67d6` | Theme |

## Signature

```tl
theme#a00e67d6 flags:# creator:flags.0?true default:flags.1?true for_chat:flags.5?true id:long access_hash:long slug:string title:string document:flags.2?Document settings:flags.3?Vector<ThemeSettings> emoticon:flags.6?string installs_count:flags.4?int = Theme;
```

## Used by

### Returned by 3

[`account.createTheme`](../../method/account.createTheme/README.md) , [`account.getTheme`](../../method/account.getTheme/README.md) , [`account.updateTheme`](../../method/account.updateTheme/README.md)

### Contained in 2

[`account.themes`](../../constructor/account.themes/README.md) , [`updateTheme`](../../constructor/updateTheme/README.md)

## Layer history

* [Layer 105](../../layer/105/README.md) : Added
