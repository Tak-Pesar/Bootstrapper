[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / uploadTheme

# account.uploadTheme

Upload theme

```tl
account.uploadTheme#1c3db333 flags:# file:InputFile thumb:flags.0?InputFile file_name:string mime_type:string = Document;
```

* ID : `#1c3db333`
* Schema : API , Layer 233
* Added : [Layer 105](../../layer/105/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.uploadTheme/](https://tl.liveproto.dev/method/account.uploadTheme/)
* Telegram docs : [core.telegram.org/method/account.uploadTheme](https://core.telegram.org/method/account.uploadTheme)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `file` | [`InputFile`](../../type/InputFile/README.md) | Required | Previously uploaded theme file with platform-specific colors for UI components, can be left unset when creating themes that only modify the wallpaper or accent colors |
| `thumb` | [`InputFile`](../../type/InputFile/README.md) | Optional `flags.0` | Thumbnail |
| `file_name` | `string` | Required | File name |
| `mime_type` | `string` | Required | MIME type, must be application/x-tgtheme-{format}, where format depends on the client |

## Result

[`Document`](../../type/Document/README.md)

Constructors that can be returned : [`documentEmpty`](../../constructor/documentEmpty/README.md) , [`document`](../../constructor/document/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `THEME_FILE_INVALID` | Invalid theme file provided |
| 400 | `THEME_MIME_INVALID` | The theme's MIME type is invalid |

## Related

[`account.createTheme`](../../method/account.createTheme/README.md) , [`account.getTheme`](../../method/account.getTheme/README.md) , [`account.getThemes`](../../method/account.getThemes/README.md) , [`account.installTheme`](../../method/account.installTheme/README.md) , [`account.saveTheme`](../../method/account.saveTheme/README.md) , [`account.updateTheme`](../../method/account.updateTheme/README.md) , [`account.getChatThemes`](../../method/account.getChatThemes/README.md) , [`account.getUniqueGiftChatThemes`](../../method/account.getUniqueGiftChatThemes/README.md)

## Layer history

* [Layer 105](../../layer/105/README.md) : Added
