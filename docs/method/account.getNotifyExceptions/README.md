[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getNotifyExceptions

# account.getNotifyExceptions

Returns list of chats with non-default notification settings

```tl
account.getNotifyExceptions#53577479 flags:# compare_sound:flags.1?true compare_stories:flags.2?true peer:flags.0?InputNotifyPeer = Updates;
```

* ID : `#53577479`
* Schema : API , Layer 233
* Added : [Layer 90](../../layer/90/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getNotifyExceptions/](https://tl.liveproto.dev/method/account.getNotifyExceptions/)
* Telegram docs : [core.telegram.org/method/account.getNotifyExceptions](https://core.telegram.org/method/account.getNotifyExceptions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `compare_sound` | `true` | Flag `flags.1` | If set, chats with non-default sound will be returned |
| `compare_stories` | `true` | Flag `flags.2` | If set, chats with non-default notification settings for stories will be returned |
| `peer` | [`InputNotifyPeer`](../../type/InputNotifyPeer/README.md) | Optional `flags.0` | If specified, only chats of the specified category will be returned |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Related

[`account.getNotifySettings`](../../method/account.getNotifySettings/README.md) , [`account.getReactionsNotifySettings`](../../method/account.getReactionsNotifySettings/README.md) , [`account.resetNotifySettings`](../../method/account.resetNotifySettings/README.md) , [`account.updateNotifySettings`](../../method/account.updateNotifySettings/README.md) , [`account.deleteAutoSaveExceptions`](../../method/account.deleteAutoSaveExceptions/README.md) , [`account.setReactionsNotifySettings`](../../method/account.setReactionsNotifySettings/README.md) , [`account.deleteWebBrowserSettingsExceptions`](../../method/account.deleteWebBrowserSettingsExceptions/README.md) , [`account.toggleNoPaidMessagesException`](../../method/account.toggleNoPaidMessagesException/README.md)

## Layer history

* [Layer 160](../../layer/160/README.md) : Changed
* [Layer 90](../../layer/90/README.md) : Added
