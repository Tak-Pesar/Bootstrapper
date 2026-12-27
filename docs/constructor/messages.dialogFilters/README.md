[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / dialogFilters

# messages.dialogFilters

Folder and folder tags information

```tl
messages.dialogFilters#2ad93719 flags:# tags_enabled:flags.0?true filters:Vector<DialogFilter> = messages.DialogFilters;
```

* ID : `#2ad93719`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.dialogFilters/](https://tl.liveproto.dev/constructor/messages.dialogFilters/)
* Telegram docs : [core.telegram.org/constructor/messages.dialogFilters](https://core.telegram.org/constructor/messages.dialogFilters)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `tags_enabled` | `true` | Flag `flags.0` | Whether folder tags are enabled |
| `filters` | `Vector<`[`DialogFilter`](../../type/DialogFilter/README.md)`>` | Required | Folders |

## Type

[`messages.DialogFilters`](../../type/messages.DialogFilters/README.md)

## Related

[`messages.dialogs`](../../constructor/messages.dialogs/README.md) , [`messages.dialogsSlice`](../../constructor/messages.dialogsSlice/README.md) , [`messages.peerDialogs`](../../constructor/messages.peerDialogs/README.md) , [`messages.savedDialogs`](../../constructor/messages.savedDialogs/README.md) , [`messages.dialogsNotModified`](../../constructor/messages.dialogsNotModified/README.md) , [`messages.savedDialogsSlice`](../../constructor/messages.savedDialogsSlice/README.md) , [`messages.savedDialogsNotModified`](../../constructor/messages.savedDialogsNotModified/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
