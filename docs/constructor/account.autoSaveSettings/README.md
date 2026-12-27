[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / autoSaveSettings

# account.autoSaveSettings

Contains media autosave settings

```tl
account.autoSaveSettings#4c3e069d users_settings:AutoSaveSettings chats_settings:AutoSaveSettings broadcasts_settings:AutoSaveSettings exceptions:Vector<AutoSaveException> chats:Vector<Chat> users:Vector<User> = account.AutoSaveSettings;
```

* ID : `#4c3e069d`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.autoSaveSettings/](https://tl.liveproto.dev/constructor/account.autoSaveSettings/)
* Telegram docs : [core.telegram.org/constructor/account.autoSaveSettings](https://core.telegram.org/constructor/account.autoSaveSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `users_settings` | [`AutoSaveSettings`](../../type/AutoSaveSettings/README.md) | Required | Default media autosave settings for private chats |
| `chats_settings` | [`AutoSaveSettings`](../../type/AutoSaveSettings/README.md) | Required | Default media autosave settings for groups and supergroups |
| `broadcasts_settings` | [`AutoSaveSettings`](../../type/AutoSaveSettings/README.md) | Required | Default media autosave settings for channels |
| `exceptions` | `Vector<`[`AutoSaveException`](../../type/AutoSaveException/README.md)`>` | Required | Peer-specific granular autosave settings |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats mentioned in the peer-specific granular autosave settings |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in the peer-specific granular autosave settings |

## Type

[`account.AutoSaveSettings`](../../type/account.AutoSaveSettings/README.md)

## Related

[`account.autoDownloadSettings`](../../constructor/account.autoDownloadSettings/README.md) , [`account.contentSettings`](../../constructor/account.contentSettings/README.md) , [`account.passwordSettings`](../../constructor/account.passwordSettings/README.md) , [`account.passwordInputSettings`](../../constructor/account.passwordInputSettings/README.md) , [`account.webBrowserSettings`](../../constructor/account.webBrowserSettings/README.md) , [`account.webBrowserSettingsNotModified`](../../constructor/account.webBrowserSettingsNotModified/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
