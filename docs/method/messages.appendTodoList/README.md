[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / appendTodoList

# messages.appendTodoList

Appends one or more items to a todo list

```tl
messages.appendTodoList#21a61057 peer:InputPeer msg_id:int list:Vector<TodoItem> = Updates;
```

* ID : `#21a61057`
* Schema : API , Layer 233
* Added : [Layer 205](../../layer/205/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.appendTodoList/](https://tl.liveproto.dev/method/messages.appendTodoList/)
* Telegram docs : [core.telegram.org/method/messages.appendTodoList](https://core.telegram.org/method/messages.appendTodoList)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the todo list was posted |
| `msg_id` | `int` | Required | ID of the message with the todo list |
| `list` | `Vector<`[`TodoItem`](../../type/TodoItem/README.md)`>` | Required | Items to append |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `TODO_ITEM_DUPLICATE` | Duplicate checklist items detected |
| 400 | `TODO_NOT_MODIFIED` | No todo items were specified, so no changes were made to the todo list |

## Related

[`messages.toggleTodoCompleted`](../../method/messages.toggleTodoCompleted/README.md) , [`messages.getMessageReactionsList`](../../method/messages.getMessageReactionsList/README.md)

## Layer history

* [Layer 205](../../layer/205/README.md) : Added
