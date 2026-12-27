[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputTheme

# InputTheme

Cloud theme

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputTheme/](https://tl.liveproto.dev/type/InputTheme/)
* Telegram docs : [core.telegram.org/type/InputTheme](https://core.telegram.org/type/InputTheme)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputTheme`](../../constructor/inputTheme/README.md) | `#3c5693e9` | Theme |
| [`inputThemeSlug`](../../constructor/inputThemeSlug/README.md) | `#f5890df1` | Theme by theme ID |

## Signature

```tl
inputTheme#3c5693e9 id:long access_hash:long = InputTheme;
inputThemeSlug#f5890df1 slug:string = InputTheme;
```

## Used by

### Accepted by 4

[`account.getTheme`](../../method/account.getTheme/README.md) , [`account.installTheme`](../../method/account.installTheme/README.md) , [`account.saveTheme`](../../method/account.saveTheme/README.md) , [`account.updateTheme`](../../method/account.updateTheme/README.md)

## Layer history

* [Layer 105](../../layer/105/README.md) : Added
