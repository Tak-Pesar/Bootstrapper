[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / installTheme

# account.installTheme

Install a theme

```tl
account.installTheme#c727bb3b flags:# dark:flags.0?true theme:flags.1?InputTheme format:flags.2?string base_theme:flags.3?BaseTheme = Bool;
```

* ID : `#c727bb3b`
* Schema : API , Layer 233
* Added : [Layer 105](../../layer/105/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.installTheme/](https://tl.liveproto.dev/method/account.installTheme/)
* Telegram docs : [core.telegram.org/method/account.installTheme](https://core.telegram.org/method/account.installTheme)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `dark` | `true` | Flag `flags.0` | Whether to install the dark version |
| `theme` | [`InputTheme`](../../type/InputTheme/README.md) | Optional `flags.1` | Theme to install |
| `format` | `string` | Optional `flags.2` | Theme format, a string that identifies the theming engines supported by the client |
| `base_theme` | [`BaseTheme`](../../type/BaseTheme/README.md) | Optional `flags.3` | Indicates a basic theme provided by all clients |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`account.createTheme`](../../method/account.createTheme/README.md) , [`account.getTheme`](../../method/account.getTheme/README.md) , [`account.getThemes`](../../method/account.getThemes/README.md) , [`account.saveTheme`](../../method/account.saveTheme/README.md) , [`account.updateTheme`](../../method/account.updateTheme/README.md) , [`account.uploadTheme`](../../method/account.uploadTheme/README.md) , [`account.getChatThemes`](../../method/account.getChatThemes/README.md) , [`account.installWallPaper`](../../method/account.installWallPaper/README.md)

## Layer history

* [Layer 134](../../layer/134/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Added
