[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / saveAutoDownloadSettings

# account.saveAutoDownloadSettings

Change media autodownload settings

```tl
account.saveAutoDownloadSettings#76f36233 flags:# low:flags.0?true high:flags.1?true settings:AutoDownloadSettings = Bool;
```

* ID : `#76f36233`
* Schema : API , Layer 233
* Added : [Layer 96](../../layer/96/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.saveAutoDownloadSettings/](https://tl.liveproto.dev/method/account.saveAutoDownloadSettings/)
* Telegram docs : [core.telegram.org/method/account.saveAutoDownloadSettings](https://core.telegram.org/method/account.saveAutoDownloadSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `low` | `true` | Flag `flags.0` | Whether to save media in the low data usage preset |
| `high` | `true` | Flag `flags.1` | Whether to save media in the high data usage preset |
| `settings` | [`AutoDownloadSettings`](../../type/AutoDownloadSettings/README.md) | Required | Media autodownload settings |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`account.getAutoDownloadSettings`](../../method/account.getAutoDownloadSettings/README.md) , [`account.getAutoSaveSettings`](../../method/account.getAutoSaveSettings/README.md) , [`account.saveAutoSaveSettings`](../../method/account.saveAutoSaveSettings/README.md) , [`account.deleteAutoSaveExceptions`](../../method/account.deleteAutoSaveExceptions/README.md) , [`account.changeAuthorizationSettings`](../../method/account.changeAuthorizationSettings/README.md) , [`account.getContentSettings`](../../method/account.getContentSettings/README.md) , [`account.getNotifySettings`](../../method/account.getNotifySettings/README.md) , [`account.getPasswordSettings`](../../method/account.getPasswordSettings/README.md)

## Layer history

* [Layer 96](../../layer/96/README.md) : Added
