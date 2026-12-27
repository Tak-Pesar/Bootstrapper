[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / dialogsSlice

# messages.dialogsSlice

Incomplete list of dialogs with messages and auxiliary data

```tl
messages.dialogsSlice#71e094f3 count:int dialogs:Vector<Dialog> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Dialogs;
```

* ID : `#71e094f3`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.dialogsSlice/](https://tl.liveproto.dev/constructor/messages.dialogsSlice/)
* Telegram docs : [core.telegram.org/constructor/messages.dialogsSlice](https://core.telegram.org/constructor/messages.dialogsSlice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `count` | `int` | Required | Total number of dialogs |
| `dialogs` | `Vector<`[`Dialog`](../../type/Dialog/README.md)`>` | Required | List of dialogs |
| `messages` | `Vector<`[`Message`](../../type/Message/README.md)`>` | Required | List of last messages from dialogs |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | List of chats mentioned in dialogs |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | List of users mentioned in messages and chats |

## Type

[`messages.Dialogs`](../../type/messages.Dialogs/README.md)

Other constructors of this type : [`messages.dialogs`](../../constructor/messages.dialogs/README.md) , [`messages.dialogsNotModified`](../../constructor/messages.dialogsNotModified/README.md)

## Related

[`messages.savedDialogsSlice`](../../constructor/messages.savedDialogsSlice/README.md) , [`messages.dialogs`](../../constructor/messages.dialogs/README.md) , [`messages.chatsSlice`](../../constructor/messages.chatsSlice/README.md) , [`messages.dialogFilters`](../../constructor/messages.dialogFilters/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.peerDialogs`](../../constructor/messages.peerDialogs/README.md) , [`messages.savedDialogs`](../../constructor/messages.savedDialogs/README.md) , [`messages.dialogsNotModified`](../../constructor/messages.dialogsNotModified/README.md)

## Layer history

* [Layer 234](../../layer/234/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
