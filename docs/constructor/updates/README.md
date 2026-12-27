[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / updates

# updates

Full constructor of updates

```tl
updates#74ae4240 updates:Vector<Update> users:Vector<User> chats:Vector<Chat> date:int seq:int = Updates;
```

* ID : `#74ae4240`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/updates/](https://tl.liveproto.dev/constructor/updates/)
* Telegram docs : [core.telegram.org/constructor/updates](https://core.telegram.org/constructor/updates)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `updates` | `Vector<`[`Update`](../../type/Update/README.md)`>` | Required | List of updates |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | List of users mentioned in updates |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | List of chats mentioned in updates |
| `date` | `int` | Required | Current date |
| `seq` | `int` | Required | Total number of sent updates |

## Type

[`Updates`](../../type/Updates/README.md)

Other constructors of this type : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
