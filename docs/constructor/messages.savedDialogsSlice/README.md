[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / savedDialogsSlice

# messages.savedDialogsSlice

Incomplete list of saved message dialogs with messages and auxiliary data

```tl
messages.savedDialogsSlice#44ba9dd9 count:int dialogs:Vector<SavedDialog> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.SavedDialogs;
```

* ID : `#44ba9dd9`
* Schema : API , Layer 233
* Added : [Layer 170](../../layer/170/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.savedDialogsSlice/](https://tl.liveproto.dev/constructor/messages.savedDialogsSlice/)
* Telegram docs : [core.telegram.org/constructor/messages.savedDialogsSlice](https://core.telegram.org/constructor/messages.savedDialogsSlice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `count` | `int` | Required | Total number of saved message dialogs |
| `dialogs` | `Vector<`[`SavedDialog`](../../type/SavedDialog/README.md)`>` | Required | List of saved message dialogs |
| `messages` | `Vector<`[`Message`](../../type/Message/README.md)`>` | Required | List of last messages from dialogs |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`messages.SavedDialogs`](../../type/messages.SavedDialogs/README.md)

Other constructors of this type : [`messages.savedDialogs`](../../constructor/messages.savedDialogs/README.md) , [`messages.savedDialogsNotModified`](../../constructor/messages.savedDialogsNotModified/README.md)

## Related

[`messages.dialogsSlice`](../../constructor/messages.dialogsSlice/README.md) , [`messages.savedDialogs`](../../constructor/messages.savedDialogs/README.md) , [`messages.savedDialogsNotModified`](../../constructor/messages.savedDialogsNotModified/README.md) , [`messages.dialogs`](../../constructor/messages.dialogs/README.md) , [`messages.chatsSlice`](../../constructor/messages.chatsSlice/README.md) , [`messages.dialogFilters`](../../constructor/messages.dialogFilters/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.peerDialogs`](../../constructor/messages.peerDialogs/README.md)

## Layer history

* [Layer 170](../../layer/170/README.md) : Added
