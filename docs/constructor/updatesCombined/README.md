[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / updatesCombined

# updatesCombined

Constructor for a group of updates

```tl
updatesCombined#725b04c3 updates:Vector<Update> users:Vector<User> chats:Vector<Chat> date:int seq_start:int seq:int = Updates;
```

* ID : `#725b04c3`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/updatesCombined/](https://tl.liveproto.dev/constructor/updatesCombined/)
* Telegram docs : [core.telegram.org/constructor/updatesCombined](https://core.telegram.org/constructor/updatesCombined)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `updates` | `Vector<`[`Update`](../../type/Update/README.md)`>` | Required | List of updates |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | List of users mentioned in updates |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | List of chats mentioned in updates |
| `date` | `int` | Required | Current date |
| `seq_start` | `int` | Required | Value seq for the earliest update in a group |
| `seq` | `int` | Required | Value seq for the latest update in a group |

## Type

[`Updates`](../../type/Updates/README.md)

Other constructors of this type : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
