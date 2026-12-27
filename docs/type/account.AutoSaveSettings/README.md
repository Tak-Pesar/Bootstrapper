[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / AutoSaveSettings

# account.AutoSaveSettings

Contains media autosave settings

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.AutoSaveSettings/](https://tl.liveproto.dev/type/account.AutoSaveSettings/)
* Telegram docs : [core.telegram.org/type/account.AutoSaveSettings](https://core.telegram.org/type/account.AutoSaveSettings)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.autoSaveSettings`](../../constructor/account.autoSaveSettings/README.md) | `#4c3e069d` | Contains media autosave settings |

## Signature

```tl
account.autoSaveSettings#4c3e069d users_settings:AutoSaveSettings chats_settings:AutoSaveSettings broadcasts_settings:AutoSaveSettings exceptions:Vector<AutoSaveException> chats:Vector<Chat> users:Vector<User> = account.AutoSaveSettings;
```

## Used by

### Returned by 1

[`account.getAutoSaveSettings`](../../method/account.getAutoSaveSettings/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
