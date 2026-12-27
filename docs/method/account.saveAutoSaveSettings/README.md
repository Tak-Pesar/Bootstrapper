[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / saveAutoSaveSettings

# account.saveAutoSaveSettings

Modify autosave settings

```tl
account.saveAutoSaveSettings#d69b8361 flags:# users:flags.0?true chats:flags.1?true broadcasts:flags.2?true peer:flags.3?InputPeer settings:AutoSaveSettings = Bool;
```

* ID : `#d69b8361`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.saveAutoSaveSettings/](https://tl.liveproto.dev/method/account.saveAutoSaveSettings/)
* Telegram docs : [core.telegram.org/method/account.saveAutoSaveSettings](https://core.telegram.org/method/account.saveAutoSaveSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `users` | `true` | Flag `flags.0` | Whether the new settings should affect all private chats |
| `chats` | `true` | Flag `flags.1` | Whether the new settings should affect all groups |
| `broadcasts` | `true` | Flag `flags.2` | Whether the new settings should affect all channels |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.3` | Whether the new settings should affect a specific peer |
| `settings` | [`AutoSaveSettings`](../../type/AutoSaveSettings/README.md) | Required | The new autosave settings |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`account.getAutoSaveSettings`](../../method/account.getAutoSaveSettings/README.md) , [`account.saveAutoDownloadSettings`](../../method/account.saveAutoDownloadSettings/README.md) , [`account.deleteAutoSaveExceptions`](../../method/account.deleteAutoSaveExceptions/README.md) , [`account.getAutoDownloadSettings`](../../method/account.getAutoDownloadSettings/README.md) , [`account.changeAuthorizationSettings`](../../method/account.changeAuthorizationSettings/README.md) , [`account.getContentSettings`](../../method/account.getContentSettings/README.md) , [`account.getNotifySettings`](../../method/account.getNotifySettings/README.md) , [`account.getPasswordSettings`](../../method/account.getPasswordSettings/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
