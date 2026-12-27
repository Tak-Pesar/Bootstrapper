[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / SavedDialogs

# messages.SavedDialogs

Represents some saved message dialogs

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.SavedDialogs/](https://tl.liveproto.dev/type/messages.SavedDialogs/)
* Telegram docs : [core.telegram.org/type/messages.SavedDialogs](https://core.telegram.org/type/messages.SavedDialogs)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.savedDialogs`](../../constructor/messages.savedDialogs/README.md) | `#f83ae221` | Represents some saved message dialogs |
| [`messages.savedDialogsSlice`](../../constructor/messages.savedDialogsSlice/README.md) | `#44ba9dd9` | Incomplete list of saved message dialogs with messages and auxiliary data |
| [`messages.savedDialogsNotModified`](../../constructor/messages.savedDialogsNotModified/README.md) | `#c01f6fe8` | The saved dialogs haven't changed |

## Signature

```tl
messages.savedDialogs#f83ae221 dialogs:Vector<SavedDialog> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.SavedDialogs;
messages.savedDialogsSlice#44ba9dd9 count:int dialogs:Vector<SavedDialog> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.SavedDialogs;
messages.savedDialogsNotModified#c01f6fe8 count:int = messages.SavedDialogs;
```

## Used by

### Returned by 3

[`messages.getPinnedSavedDialogs`](../../method/messages.getPinnedSavedDialogs/README.md) , [`messages.getSavedDialogs`](../../method/messages.getSavedDialogs/README.md) , [`messages.getSavedDialogsByID`](../../method/messages.getSavedDialogsByID/README.md)

## Layer history

* [Layer 170](../../layer/170/README.md) : Added
