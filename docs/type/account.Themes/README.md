[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / Themes

# account.Themes

Installed themes

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.Themes/](https://tl.liveproto.dev/type/account.Themes/)
* Telegram docs : [core.telegram.org/type/account.Themes](https://core.telegram.org/type/account.Themes)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.themesNotModified`](../../constructor/account.themesNotModified/README.md) | `#f41eb622` | No new themes were installed |
| [`account.themes`](../../constructor/account.themes/README.md) | `#9a3d8c6d` | Installed themes |

## Signature

```tl
account.themesNotModified#f41eb622 = account.Themes;
account.themes#9a3d8c6d hash:long themes:Vector<Theme> = account.Themes;
```

## Used by

### Returned by 2

[`account.getChatThemes`](../../method/account.getChatThemes/README.md) , [`account.getThemes`](../../method/account.getThemes/README.md)

## Layer history

* [Layer 105](../../layer/105/README.md) : Added
