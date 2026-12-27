[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / todoList

# todoList

Represents a todo list

```tl
todoList#49b92a26 flags:# others_can_append:flags.0?true others_can_complete:flags.1?true title:TextWithEntities list:Vector<TodoItem> = TodoList;
```

* ID : `#49b92a26`
* Schema : API , Layer 233
* Added : [Layer 205](../../layer/205/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/todoList/](https://tl.liveproto.dev/constructor/todoList/)
* Telegram docs : [core.telegram.org/constructor/todoList](https://core.telegram.org/constructor/todoList)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `others_can_append` | `true` | Flag `flags.0` | If set, users different from the creator of the list can append items to the list |
| `others_can_complete` | `true` | Flag `flags.1` | If set, users different from the creator of the list can complete items in the list |
| `title` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | Title of the todo list, maximum length equal to todo\_title\_length\_max |
| `list` | `Vector<`[`TodoItem`](../../type/TodoItem/README.md)`>` | Required | Items of the list |

## Type

[`TodoList`](../../type/TodoList/README.md)

## Related

[`emojiList`](../../constructor/emojiList/README.md) , [`todoCompletion`](../../constructor/todoCompletion/README.md) , [`todoItem`](../../constructor/todoItem/README.md) , [`inputMediaTodo`](../../constructor/inputMediaTodo/README.md) , [`pageBlockList`](../../constructor/pageBlockList/README.md) , [`emojiListNotModified`](../../constructor/emojiListNotModified/README.md) , [`messageActionTodoCompletions`](../../constructor/messageActionTodoCompletions/README.md) , [`pageBlockOrderedList`](../../constructor/pageBlockOrderedList/README.md)

## Layer history

* [Layer 205](../../layer/205/README.md) : Added
