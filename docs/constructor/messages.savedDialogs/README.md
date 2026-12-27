[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / savedDialogs

# messages.savedDialogs

Represents some saved message dialogs

```tl
messages.savedDialogs#f83ae221 dialogs:Vector<SavedDialog> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.SavedDialogs;
```

* ID : `#f83ae221`
* Schema : API , Layer 233
* Added : [Layer 170](../../layer/170/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.savedDialogs/](https://tl.liveproto.dev/constructor/messages.savedDialogs/)
* Telegram docs : [core.telegram.org/constructor/messages.savedDialogs](https://core.telegram.org/constructor/messages.savedDialogs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `dialogs` | `Vector<`[`SavedDialog`](../../type/SavedDialog/README.md)`>` | Required | Saved message dialogs |
| `messages` | `Vector<`[`Message`](../../type/Message/README.md)`>` | Required | List of last messages from each saved dialog |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`messages.SavedDialogs`](../../type/messages.SavedDialogs/README.md)

Other constructors of this type : [`messages.savedDialogsSlice`](../../constructor/messages.savedDialogsSlice/README.md) , [`messages.savedDialogsNotModified`](../../constructor/messages.savedDialogsNotModified/README.md)

## Related

[`messages.savedDialogsSlice`](../../constructor/messages.savedDialogsSlice/README.md) , [`messages.savedDialogsNotModified`](../../constructor/messages.savedDialogsNotModified/README.md) , [`messages.dialogs`](../../constructor/messages.dialogs/README.md) , [`messages.dialogFilters`](../../constructor/messages.dialogFilters/README.md) , [`messages.dialogsSlice`](../../constructor/messages.dialogsSlice/README.md) , [`messages.peerDialogs`](../../constructor/messages.peerDialogs/README.md) , [`messages.savedGifs`](../../constructor/messages.savedGifs/README.md) , [`messages.dialogsNotModified`](../../constructor/messages.dialogsNotModified/README.md)

## Layer history

* [Layer 170](../../layer/170/README.md) : Added
