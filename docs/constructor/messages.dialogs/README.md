[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / dialogs

# messages.dialogs

Full list of chats with messages and auxiliary data

```tl
messages.dialogs#15ba6c40 dialogs:Vector<Dialog> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Dialogs;
```

* ID : `#15ba6c40`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.dialogs/](https://tl.liveproto.dev/constructor/messages.dialogs/)
* Telegram docs : [core.telegram.org/constructor/messages.dialogs](https://core.telegram.org/constructor/messages.dialogs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `dialogs` | `Vector<`[`Dialog`](../../type/Dialog/README.md)`>` | Required | List of chats |
| `messages` | `Vector<`[`Message`](../../type/Message/README.md)`>` | Required | List of last messages from each chat |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | List of groups mentioned in the chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | List of users mentioned in messages and groups |

## Type

[`messages.Dialogs`](../../type/messages.Dialogs/README.md)

Other constructors of this type : [`messages.dialogsSlice`](../../constructor/messages.dialogsSlice/README.md) , [`messages.dialogsNotModified`](../../constructor/messages.dialogsNotModified/README.md)

## Related

[`messages.dialogFilters`](../../constructor/messages.dialogFilters/README.md) , [`messages.dialogsSlice`](../../constructor/messages.dialogsSlice/README.md) , [`messages.peerDialogs`](../../constructor/messages.peerDialogs/README.md) , [`messages.savedDialogs`](../../constructor/messages.savedDialogs/README.md) , [`messages.dialogsNotModified`](../../constructor/messages.dialogsNotModified/README.md) , [`messages.savedDialogsSlice`](../../constructor/messages.savedDialogsSlice/README.md) , [`messages.savedDialogsNotModified`](../../constructor/messages.savedDialogsNotModified/README.md)

## Layer history

* [Layer 234](../../layer/234/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
