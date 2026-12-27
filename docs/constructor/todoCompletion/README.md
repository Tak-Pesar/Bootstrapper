[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / todoCompletion

# todoCompletion

A completed todo list item

```tl
todoCompletion#221bb5e4 id:int completed_by:Peer date:int = TodoCompletion;
```

* ID : `#221bb5e4`
* Schema : API , Layer 233
* Added : [Layer 205](../../layer/205/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/todoCompletion/](https://tl.liveproto.dev/constructor/todoCompletion/)
* Telegram docs : [core.telegram.org/constructor/todoCompletion](https://core.telegram.org/constructor/todoCompletion)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `int` | Required | The ID of the completed item |
| `completed_by` | [`Peer`](../../type/Peer/README.md) | Required | ID of the user that completed the item |
| `date` | `int` | Required | When was the item completed |

## Type

[`TodoCompletion`](../../type/TodoCompletion/README.md)

## Related

[`messageActionTodoCompletions`](../../constructor/messageActionTodoCompletions/README.md) , [`todoItem`](../../constructor/todoItem/README.md) , [`todoList`](../../constructor/todoList/README.md) , [`inputMediaTodo`](../../constructor/inputMediaTodo/README.md) , [`messageActionTodoAppendTasks`](../../constructor/messageActionTodoAppendTasks/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 205](../../layer/205/README.md) : Added
