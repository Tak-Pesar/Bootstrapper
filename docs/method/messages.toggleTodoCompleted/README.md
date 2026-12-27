[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / toggleTodoCompleted

# messages.toggleTodoCompleted

Mark one or more items of a todo list as completed or not completed

```tl
messages.toggleTodoCompleted#d3e03124 peer:InputPeer msg_id:int completed:Vector<int> incompleted:Vector<int> = Updates;
```

* ID : `#d3e03124`
* Schema : API , Layer 233
* Added : [Layer 205](../../layer/205/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.toggleTodoCompleted/](https://tl.liveproto.dev/method/messages.toggleTodoCompleted/)
* Telegram docs : [core.telegram.org/method/messages.toggleTodoCompleted](https://core.telegram.org/method/messages.toggleTodoCompleted)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the todo list was posted |
| `msg_id` | `int` | Required | ID of the message with the todo list |
| `completed` | `Vector<int>` | Required | Items to mark as completed |
| `incompleted` | `Vector<int>` | Required | Items to mark as not completed |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.appendTodoList`](../../method/messages.appendTodoList/README.md)

## Layer history

* [Layer 205](../../layer/205/README.md) : Added
